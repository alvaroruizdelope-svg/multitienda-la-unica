<?php
/**
 * Plugin Name: La Única — Cupones de primera compra
 * Description: Añade la restricción «Solo primera compra» a los cupones de WooCommerce.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * Requires at least: 7.0
 * Requires Plugins: woocommerce
 * WC requires at least: 11.3.1
 * WC tested up to: 11.3.1
 * Text Domain: la-unica-primera-compra
 */

namespace LaUnica\PrimeraCompra;

use Automattic\WooCommerce\StoreApi\Exceptions\RouteException;
use Automattic\WooCommerce\Utilities\FeaturesUtil;
use Automattic\WooCommerce\Utilities\OrderUtil;

defined( 'ABSPATH' ) || exit;

add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( FeaturesUtil::class ) ) {
			FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
			FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
		}
	}
);

add_action(
	'woocommerce_init',
	static function () {
		add_action( 'woocommerce_coupon_options_usage_restriction', array( Coupon::class, 'render' ), 10, 2 );
		add_action( 'woocommerce_coupon_options_save', array( Coupon::class, 'save' ), 10, 2 );
		add_filter( 'woocommerce_coupon_is_valid', array( Coupon::class, 'validate_history' ), 10, 3 );
		add_filter( 'woocommerce_coupon_error', array( Coupon::class, 'removed_message' ), 10, 3 );

		add_action( 'woocommerce_checkout_order_created', array( Checkout::class, 'reserve' ), 100 );
		add_action( 'woocommerce_store_api_checkout_order_processed', array( Checkout::class, 'reserve_store_api' ), 100 );
		add_action( 'woocommerce_before_pay_action', array( Checkout::class, 'reserve_order_pay' ), 100 );

		add_filter( 'woocommerce_order_query_args', array( History::class, 'hpos_query' ) );
		add_filter( 'woocommerce_order_data_store_cpt_get_orders_query', array( History::class, 'legacy_query' ), 10, 2 );
	}
);

final class Coupon {
	const META = '_lau_first_purchase_only';

	private static $history_errors = array();

	public static function removed_message( $message, $code, $coupon ) {
		// Classic checkout replaces the error with a generic notice when it removes a coupon.
		if ( \WC_Coupon::E_WC_COUPON_INVALID_REMOVED === $code && $coupon instanceof \WC_Coupon ) {
			return self::$history_errors[ $coupon->get_id() ] ?? $message;
		}
		return $message;
	}

	public static function message(): string {
		return __( 'Este cupón es exclusivo para clientes que realizan su primera compra.', 'la-unica-primera-compra' );
	}

	public static function restricted( \WC_Coupon $coupon ): bool {
		return 'yes' === $coupon->get_meta( self::META, true );
	}

	public static function render( $coupon_id, \WC_Coupon $coupon ): void {
		woocommerce_wp_checkbox(
			array(
				'id'          => self::META,
				'label'       => __( 'Solo primera compra', 'la-unica-primera-compra' ),
				'description' => __( 'Limita este cupón a clientes sin una compra anterior válida.', 'la-unica-primera-compra' ),
				'value'       => self::restricted( $coupon ) ? 'yes' : 'no',
			)
		);
	}

	public static function save( $coupon_id, \WC_Coupon $coupon ): void {
		// WooCommerce has already checked its meta-box nonce and validated the save.
		if ( ! current_user_can( 'edit_post', $coupon_id ) ) {
			return;
		}

		if ( isset( $_POST[ self::META ] ) && 'yes' === $_POST[ self::META ] ) {
			$coupon->update_meta_data( self::META, 'yes' );
		} else {
			$coupon->delete_meta_data( self::META );
		}

		$coupon->save_meta_data();
	}

	public static function validate_history( $valid, \WC_Coupon $coupon, \WC_Discounts $discounts ) {
		if ( ! $valid || ! self::restricted( $coupon ) ) {
			return $valid;
		}

		$target = $discounts->get_object();
		if ( $target instanceof \WC_Order ) {
			$identities = History::identities( $target->get_customer_id(), $target->get_billing_email() );
			$order_id   = $target->get_id();
		} elseif ( $target instanceof \WC_Cart ) {
			$customer   = WC()->customer;
			$identities = History::identities( get_current_user_id(), $customer ? $customer->get_billing_email() : '' );
			$order_id   = 0;
		} else {
			return $valid;
		}

		// Cart totals can validate several coupons more than once in the same request.
		// Final checkout never uses this cache, and checks active reservations as well.
		static $results = array();
		$key = serialize( array( $identities, $order_id ) );
		unset( self::$history_errors[ $coupon->get_id() ] );
		try {
			if ( ! isset( $results[ $key ] ) ) {
				$results[ $key ] = History::exists( $identities, $order_id );
			}
			if ( $results[ $key ] ) {
				throw new \RuntimeException( self::message(), \WC_Coupon::E_WC_COUPON_INVALID_FILTERED );
			}
		} catch ( \RuntimeException $error ) {
			self::$history_errors[ $coupon->get_id() ] = $error->getMessage();
			throw $error;
		}

		return $valid;
	}
}

final class History {
	const RESERVATION = '_lau_first_purchase_reserved';
	const QUERY_ARG   = 'lau_first_purchase_reservations';

	public static function identities( int $customer_id, string $email ): array {
		$identities = $customer_id > 0 ? array( $customer_id ) : array();
		if ( is_email( $email ) ) {
			$identities[] = strtolower( $email );
		}
		return $identities;
	}

	public static function exists( array $identities, int $exclude, bool $include_reservations = false ): bool {
		if ( ! $identities ) {
			return false;
		}

		$args = array(
			'type'     => 'shop_order',
			'customer' => $identities, // WooCommerce matches the customer ID OR the billing email.
			'exclude'  => $exclude ? array( $exclude ) : array(),
			'return'   => 'ids',
			'limit'    => 1,
			'orderby'  => 'none',
		);

		// Read pending first so a concurrent transition from pending to processing
		// cannot move a reserved order out of both queries.
		if ( $include_reservations && self::matching_orders( $args + array( 'status' => 'wc-pending', self::QUERY_ARG => true ) ) ) {
			return true;
		}

		return self::matching_orders(
			$args + array( 'status' => array( 'wc-processing', 'wc-completed', 'wc-on-hold', 'wc-refunded' ) )
		);
	}

	private static function matching_orders( array $args ): bool {
		global $wpdb;

		$orders = wc_get_orders( $args );
		if ( ! is_array( $orders ) || $wpdb->last_error ) {
			throw new \RuntimeException( Checkout::retry_message() );
		}
		return ! empty( $orders );
	}

	private static function reservation_clause(): array {
		return array( 'key' => self::RESERVATION, 'value' => 'yes' );
	}

	public static function hpos_query( array $args ): array {
		if ( ! empty( $args[ self::QUERY_ARG ] ) && OrderUtil::custom_orders_table_usage_is_enabled() ) {
			$args['meta_query'] = array( self::reservation_clause() );
			unset( $args[ self::QUERY_ARG ] );
		}
		return $args;
	}

	public static function legacy_query( array $wp_query_args, array $args ): array {
		if ( ! empty( $args[ self::QUERY_ARG ] ) ) {
			$wp_query_args['meta_query']    = array( 'relation' => 'AND', $wp_query_args['meta_query'], self::reservation_clause() );
			$wp_query_args['cache_results'] = false;
		}
		return $wp_query_args;
	}
}

final class Checkout {
	public static function retry_message(): string {
		return __( 'No se ha podido comprobar el cupón de primera compra. Vuelve a intentarlo.', 'la-unica-primera-compra' );
	}

	public static function reserve_store_api( \WC_Order $order ): void {
		try {
			self::reserve( $order );
		} catch ( \RuntimeException $error ) {
			throw new RouteException( 'lau_first_purchase_coupon', $error->getMessage(), 409 );
		}
	}

	public static function reserve_order_pay( \WC_Order $order ): void {
		try {
			self::reserve( $order );
		} catch ( \RuntimeException $error ) {
			// The classic order-pay handler stops before calling the gateway if an error notice exists.
			wc_add_notice( $error->getMessage(), 'error' );
		}
	}

	public static function reserve( \WC_Order $order ): void {
		foreach ( $order->get_coupon_codes() as $code ) {
			if ( Coupon::restricted( new \WC_Coupon( $code ) ) ) {
				self::reserve_restricted_order( $order );
				return;
			}
		}

		// A pending order can be reused with a different set of coupons.
		if ( $order->meta_exists( History::RESERVATION ) ) {
			$order->delete_meta_data( History::RESERVATION );
			$order->save_meta_data();
		}
	}

	private static function reserve_restricted_order( \WC_Order $order ): void {
		global $wpdb;

		$identities = History::identities( $order->get_customer_id(), $order->get_billing_email() );
		if ( ! $identities || ! $order->get_id() ) {
			throw new \RuntimeException( self::retry_message() );
		}

		// Use a lock for each identity, not for each coupon. A guest and a registered
		// customer with the same billing email must contend for the same lock.
		$keys = array();
		foreach ( $identities as $identity ) {
			$keys[] = hash( 'sha256', 'lau-first-purchase|' . DB_NAME . '|' . $wpdb->prefix . '|' . $identity );
		}
		sort( $keys, SORT_STRING );

		$locked = array();
		try {
			foreach ( $keys as $key ) {
				$result = $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 3)', $key ) );
				if ( '1' !== (string) $result ) {
					throw new \RuntimeException( self::retry_message() );
				}
				$locked[] = $key;
			}

			if ( History::exists( $identities, $order->get_id(), true ) ) {
				throw new \RuntimeException( Coupon::message() );
			}

			// A retried failed order must hold a pending reservation before reaching a gateway.
			if ( $order->has_status( 'failed' ) && ! $order->update_status( 'pending' ) ) {
				throw new \RuntimeException( self::retry_message() );
			}

			$order->update_meta_data( History::RESERVATION, 'yes' );
			$order->save_meta_data();
			$order->read_meta_data( true );
			if ( 'yes' !== $order->get_meta( History::RESERVATION, true, 'edit' ) ) {
				throw new \RuntimeException( self::retry_message() );
			}
		} finally {
			foreach ( array_reverse( $locked ) as $key ) {
				$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $key ) );
			}
		}
	}
}
