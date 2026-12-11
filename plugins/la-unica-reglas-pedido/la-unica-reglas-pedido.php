<?php
/**
 * Plugin Name: La Única – Reglas de pedido
 * Description: Importe mínimo y destinos admitidos en WooCommerce.
 * Version: 1.0.0
 * Requires PHP: 8.2
 * Requires Plugins: woocommerce
 */

namespace LaUnica\ReglasPedido;

defined( 'ABSPATH' ) || exit;

const MINIMUM_OPTION = 'la_unica_minimum_order';

function minimum(): float {
	$value = get_option( MINIMUM_OPTION, '25' );
	return is_numeric( $value ) && (float) $value >= 0 ? (float) $value : 25.0;
}

add_filter( 'woocommerce_general_settings', static function ( array $settings ): array {
	$settings[] = array( 'title' => 'Reglas de pedido de La Única', 'type' => 'title', 'id' => 'la_unica_order_rules' );
	$settings[] = array(
		'title'             => 'Pedido mínimo (IVA incluido)',
		'desc'              => 'Importe de productos después de descuentos, sin gastos de envío ni otros cargos. Usa 0 para desactivar el mínimo.',
		'desc_tip'          => true,
		'id'                => MINIMUM_OPTION,
		'default'           => '25',
		'type'              => 'number',
		'custom_attributes' => array( 'min' => '0', 'step' => '0.01' ),
	);
	$settings[] = array( 'type' => 'sectionend', 'id' => 'la_unica_order_rules' );
	return $settings;
} );

add_filter( 'woocommerce_admin_settings_sanitize_option_' . MINIMUM_OPTION, static function ( $value ) {
	return is_scalar( $value ) && preg_match( '/^\d+(?:[.,]\d{1,2})?$/D', (string) $value )
		? wc_format_decimal( $value, 2 ) : (string) minimum();
} );

function allowed_countries(): array {
	return (array) apply_filters( 'la_unica_allowed_shipping_countries', array( 'ES' ) );
}

add_filter( 'woocommerce_countries_shipping_countries', static function ( array $countries ): array {
	return array_intersect_key( $countries, array_fill_keys( allowed_countries(), true ) );
} );

function destination_error( string $country, string $state, string $postcode, bool $final = false ): string {
	if ( '' === $country ) {
		return $final ? 'Indica el país de destino del pedido.' : '';
	}
	if ( ! in_array( $country, allowed_countries(), true ) ) {
		return 'Actualmente solo realizamos envíos a España.';
	}
	if ( 'ES' !== $country ) {
		return '';
	}

	$postcode = preg_replace( '/\s+/', '', $postcode );
	$prefix   = substr( $postcode, 0, 2 );
	if ( in_array( $state, array( 'GC', 'TF' ), true ) || in_array( $prefix, array( '35', '38' ), true ) ) {
		return 'Actualmente no realizamos envíos a Canarias.';
	}
	if ( in_array( $state, array( 'CE', 'ML' ), true ) || in_array( $prefix, array( '51', '52' ), true ) ) {
		return 'Los envíos a Ceuta y Melilla están pendientes de confirmación.';
	}
	return $final && ! preg_match( '/^(?:0[1-9]|[1-4][0-9]|50)[0-9]{3}$/D', $postcode )
		? 'Indica un código postal español válido para el envío.' : '';
}

add_filter( 'woocommerce_package_rates', static function ( array $rates, array $package ): array {
	$address = $package['destination'];
	return destination_error( $address['country'] ?? '', $address['state'] ?? '', $address['postcode'] ?? '' ) ? array() : $rates;
}, 100, 2 );

function minimum_error( float $total ): string {
	$missing = round( minimum() - $total, wc_get_price_decimals() );
	if ( $missing <= 0 ) {
		return '';
	}
	$price = static fn( $amount ) => html_entity_decode( wp_strip_all_tags( wc_price( $amount ) ), ENT_QUOTES, 'UTF-8' );
	return sprintf( 'Te faltan %1$s en productos para alcanzar el pedido mínimo de %2$s (IVA incluido, después de descuentos y sin gastos de envío).', $price( $missing ), $price( minimum() ) );
}

function cart_minimum_error( \WC_Cart $cart ): string {
	return $cart->is_empty() ? '' : minimum_error( (float) $cart->get_cart_contents_total() + (float) $cart->get_cart_contents_tax() );
}

function show_remaining(): void {
	if ( WC()->cart && ( $message = cart_minimum_error( WC()->cart ) ) ) {
		wc_print_notice( $message, 'notice' );
	}
}
add_action( 'woocommerce_before_cart', __NAMESPACE__ . '\show_remaining' );
add_action( 'woocommerce_review_order_before_submit', __NAMESPACE__ . '\show_remaining' );

add_action( 'woocommerce_after_checkout_validation', static function ( array $data, \WP_Error $errors ): void {
	if ( $message = cart_minimum_error( WC()->cart ) ) {
		$errors->add( 'la_unica_minimum', $message );
	}
	$prefix = ! empty( $data['ship_to_different_address'] ) && WC()->cart->needs_shipping() ? 'shipping_' : 'billing_';
	$message = destination_error( $data[ $prefix . 'country' ] ?? '', $data[ $prefix . 'state' ] ?? '', $data[ $prefix . 'postcode' ] ?? '', true );
	if ( $message ) {
		$errors->add( 'la_unica_destination', $message );
	}
}, 100, 2 );

function store_cart_notice( \WP_Error $errors, \WC_Cart $cart ): void {
	if ( $message = cart_minimum_error( $cart ) ) {
		$errors->add( 'la_unica_minimum', $message );
	}
}
add_action( 'woocommerce_store_api_cart_errors', __NAMESPACE__ . '\store_cart_notice', 10, 2 );

function posting_store_checkout( \WP_REST_Request $request ): bool {
	return 'POST' === $request->get_method() && '/wc/store/v1/checkout' === $request->get_route();
}

// El envío exprés puede aportar la dirección por primera vez en este POST.
// La validación del pedido usa los totales recalculados con esa dirección.
add_filter( 'rest_request_before_callbacks', static function ( $response, $handler, \WP_REST_Request $request ) {
	if ( posting_store_checkout( $request ) ) {
		remove_action( 'woocommerce_store_api_cart_errors', __NAMESPACE__ . '\store_cart_notice', 10 );
	}
	return $response;
}, 10, 3 );

add_filter( 'rest_request_after_callbacks', static function ( $response, $handler, \WP_REST_Request $request ) {
	if ( posting_store_checkout( $request ) ) {
		add_action( 'woocommerce_store_api_cart_errors', __NAMESPACE__ . '\store_cart_notice', 10, 2 );
	}
	return $response;
}, 10, 3 );

function order_error( \WC_Order $order ): array {
	$total = 0.0;
	foreach ( $order->get_items( 'line_item' ) as $item ) {
		$total += (float) $item->get_total() + (float) $item->get_total_tax();
	}
	if ( $message = minimum_error( $total ) ) {
		return array( 'la_unica_minimum', $message );
	}

	$shipping = $order->get_shipping_country() || $order->get_shipping_postcode() || $order->get_shipping_address_1();
	$message  = $shipping
		? destination_error( $order->get_shipping_country(), $order->get_shipping_state(), $order->get_shipping_postcode(), true )
		: destination_error( $order->get_billing_country(), $order->get_billing_state(), $order->get_billing_postcode(), true );

	return $message ? array( 'la_unica_destination', $message ) : array();
}

add_action( 'woocommerce_checkout_order_processed', static function ( $order_id, array $data, \WC_Order $order ): void {
	if ( $error = order_error( $order ) ) {
		throw new \Exception( $error[1] );
	}
}, 1, 3 );

add_action( 'woocommerce_store_api_checkout_order_processed', static function ( \WC_Order $order ): void {
	if ( $error = order_error( $order ) ) {
		throw new \Automattic\WooCommerce\StoreApi\Exceptions\RouteException( $error[0], $error[1], 400 );
	}
}, 1 );

add_action( 'woocommerce_before_pay_action', static function ( \WC_Order $order ): void {
	if ( $error = order_error( $order ) ) {
		wc_add_notice( $error[1], 'error' );
		wp_safe_redirect( $order->get_checkout_payment_url() );
		exit;
	}
}, 1 );

add_action( 'before_woocommerce_init', static function (): void {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
	}
} );
