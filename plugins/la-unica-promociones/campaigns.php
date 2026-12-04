<?php

namespace LaUnica\Promociones;

defined( 'ABSPATH' ) || exit;

function defaults(): array {
	return array(
		'bar_enabled'   => false,
		'coupon'        => 0,
		'bar_text'      => '¡{descuento} de descuento en tu primera compra! Código: {codigo}',
		'bar_start'     => '',
		'bar_end'       => '',
		'popup_enabled' => false,
		'popup_title'   => 'Descubre nuestra selección',
		'popup_text'    => '',
		'popup_start'   => '',
		'popup_end'     => '',
		'campaign'      => 'manual',
		'products'      => array(),
		'order'         => 'selection',
		'limit'         => 4,
		'delay'         => 5,
	);
}

function settings(): array {
	return wp_parse_args( (array) get_option( OPTION, array() ), defaults() );
}

function campaign_types(): array {
	return array(
		'manual' => 'Productos seleccionados manualmente',
		'new' => 'Productos nuevos (últimos 30 días)',
		'colombia' => 'Productos de Colombia',
		'espana' => 'Productos de España',
		'sale' => 'Productos en oferta',
		'featured' => 'Productos destacados',
	);
}

function order_types(): array {
	return array(
		'selection' => 'Orden de selección (manual) o más recientes',
		'date' => 'Más recientes primero',
		'title' => 'Nombre, de A a Z',
		'price_asc' => 'Precio más bajo primero',
		'price_desc' => 'Precio más alto primero',
	);
}

function parse_date( string $value ): ?\DateTimeImmutable {
	if ( '' === $value ) {
		return null;
	}
	$date = \DateTimeImmutable::createFromFormat( '!Y-m-d\TH:i', $value, wp_timezone() );
	return $date && $date->format( 'Y-m-d\TH:i' ) === $value ? $date : null;
}

function in_schedule( array $options, string $prefix ): bool {
	if ( ! $options[ $prefix . '_enabled' ] ) {
		return false;
	}
	$start = parse_date( $options[ $prefix . '_start' ] );
	$end = parse_date( $options[ $prefix . '_end' ] );
	$now = current_datetime();
	return ( ! $start || $now >= $start ) && ( ! $end || $now < $end );
}

function eligible_for_bar(): bool {
	if ( ! class_exists( \LaUnica\PrimeraCompra\History::class ) ) {
		return false;
	}
	$user = wp_get_current_user();
	if ( ! $user->exists() ) {
		return true;
	}

	$customer = WC()->customer;
	$identities = \LaUnica\PrimeraCompra\History::identities( $user->ID, $customer ? $customer->get_billing_email() : '' );
	if ( is_email( $user->user_email ) ) {
		$identities[] = strtolower( $user->user_email );
	}
	try {
		$exclude = WC()->session ? absint( WC()->session->get( 'order_awaiting_payment' ) ) : 0;
		return ! \LaUnica\PrimeraCompra\History::exists( array_unique( $identities ), $exclude, true );
	} catch ( \RuntimeException $error ) {
		return false;
	}
}

function coupon_details( int $id, bool $preview = false ): ?array {
	if ( ! $id || 'shop_coupon' !== get_post_type( $id ) ) {
		return null;
	}
	$coupon = new \WC_Coupon( $id );
	if ( ! $preview && (
		! wc_coupons_enabled() || 'publish' !== get_post_status( $id ) ||
		( $coupon->get_date_expires() && $coupon->get_date_expires()->getTimestamp() <= time() ) ||
		( $coupon->get_usage_limit() && $coupon->get_usage_count() >= $coupon->get_usage_limit() )
	) ) {
		return null;
	}

	$discount = 'percent' === $coupon->get_discount_type()
		? wc_format_localized_decimal( $coupon->get_amount() ) . ' %'
		: html_entity_decode( wp_strip_all_tags( wc_price( $coupon->get_amount() ) ), ENT_QUOTES, 'UTF-8' );
	if ( 'fixed_product' === $coupon->get_discount_type() ) {
		$discount .= ' por producto';
	}
	return array( 'code' => $coupon->get_code(), 'discount' => $discount );
}

function bar_message( array $coupon, string $message ): string {
	return strtr( $message, array( '{descuento}' => $coupon['discount'], '{codigo}' => $coupon['code'] ) );
}

function public_product( $product ): bool {
	return $product instanceof \WC_Product && ! $product->is_type( 'variation' ) &&
		'publish' === $product->get_status() && $product->is_in_stock() &&
		'hidden' !== $product->get_catalog_visibility() &&
		'' === get_post_field( 'post_password', $product->get_id() );
}

function campaign_products( array $options ): array {
	$args = array( 'status' => 'publish', 'visibility' => 'visible', 'limit' => $options['limit'], 'orderby' => 'date', 'order' => 'DESC' );
	$type = $options['campaign'];
	$sort = $options['order'];

	if ( 'manual' === $type ) {
		$products = array();
		foreach ( $options['products'] as $id ) {
			$product = wc_get_product( $id );
			if ( public_product( $product ) ) {
				$products[] = $product;
			}
		}
		if ( 'selection' !== $sort ) {
			usort( $products, static function ( \WC_Product $left, \WC_Product $right ) use ( $sort ): int {
				switch ( $sort ) {
					case 'title':
						return strnatcasecmp( $left->get_name(), $right->get_name() );
					case 'price_asc':
						return (float) $left->get_price() <=> (float) $right->get_price();
					case 'price_desc':
						return (float) $right->get_price() <=> (float) $left->get_price();
					default:
						return $right->get_date_created()->getTimestamp() <=> $left->get_date_created()->getTimestamp();
				}
			} );
		}
		return array_slice( $products, 0, $args['limit'] );
	}

	if ( 'sale' === $type ) {
		$args['include'] = wc_get_product_ids_on_sale();
		if ( ! $args['include'] ) {
			return array();
		}
	} elseif ( 'featured' === $type ) {
		$args['featured'] = true;
	} elseif ( 'new' === $type ) {
		$args['date_created'] = '>=' . ( time() - 30 * DAY_IN_SECONDS );
	} elseif ( ! taxonomy_exists( 'pa_origen' ) ) {
		return array();
	} else {
		$args['lau_promo_origin'] = $type;
	}

	if ( 'title' === $sort ) {
		$args['orderby'] = 'title';
		$args['order'] = 'ASC';
	} elseif ( in_array( $sort, array( 'price_asc', 'price_desc' ), true ) ) {
		$args['lau_promo_price'] = 'price_asc' === $sort ? 'ASC' : 'DESC';
	}

	$args['lau_promo_catalog'] = true;
	return array_values( array_filter( wc_get_products( $args ), __NAMESPACE__ . '\\public_product' ) );
}

add_filter( 'woocommerce_product_data_store_cpt_get_products_query', static function ( array $wp_query, array $args ): array {
	if ( empty( $args['lau_promo_catalog'] ) ) {
		return $wp_query;
	}
	$wp_query['has_password'] = false;
	$wp_query['meta_query'][] = array( 'key' => '_stock_status', 'value' => array( 'instock', 'onbackorder' ), 'compare' => 'IN' );
	if ( ! empty( $args['lau_promo_origin'] ) ) {
		$wp_query['tax_query'][] = array( 'taxonomy' => 'pa_origen', 'field' => 'slug', 'terms' => array( $args['lau_promo_origin'] ) );
	}
	if ( ! empty( $args['lau_promo_price'] ) ) {
		$wp_query['meta_key'] = '_price';
		$wp_query['orderby'] = 'meta_value_num';
		$wp_query['order'] = $args['lau_promo_price'];
	}
	return $wp_query;
}, 10, 2 );

function campaign_price( \WC_Product $product ): string {
	// Keep WooCommerce's currency, sale and variation formatting while displaying VAT-inclusive prices.
	$filter = static function () { return 'incl'; };
	add_filter( 'pre_option_woocommerce_tax_display_shop', $filter, 100 );
	try {
		return $product->get_price_html();
	} finally {
		remove_filter( 'pre_option_woocommerce_tax_display_shop', $filter, 100 );
	}
}
