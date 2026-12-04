<?php
/**
 * Plugin Name: La Única — Gestión de promociones
 * Description: Barra de bienvenida y campañas de productos para WooCommerce.
 * Version: 1.0.0
 * Requires at least: 7.0
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 11.3.1
 * WC tested up to: 11.3.1
 * Text Domain: la-unica-promociones
 */

namespace LaUnica\Promociones;

defined( 'ABSPATH' ) || exit;

const OPTION = 'lau_promotions';
const CAPABILITY = 'manage_woocommerce';
const VERSION = '1.0.0';

require_once __DIR__ . '/campaigns.php';
require_once __DIR__ . '/views.php';

add_action( 'before_woocommerce_init', static function () {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
	}
} );

add_action( 'woocommerce_init', static function () {
	if ( is_admin() ) {
		require_once __DIR__ . '/admin.php';
	}

	add_action( 'template_redirect', __NAMESPACE__ . '\\prepare_storefront', 0 );
} );

function enqueue_assets(): void {
	wp_enqueue_style( 'lau-promotions', plugins_url( 'assets/promotions.css', __FILE__ ), array(), VERSION );
	wp_enqueue_script( 'lau-promotions', plugins_url( 'assets/promotions.js', __FILE__ ), array(), VERSION, true );
}

function session_cookie(): string {
	return 'lau_promotions_seen_' . get_current_blog_id();
}

function prepare_storefront(): void {
	if ( is_admin() || is_cart() || is_checkout() || is_account_page() || is_feed() ||
		! ( is_front_page() || is_shop() || is_product() || is_product_taxonomy() ||
			( is_search() && 'product' === get_query_var( 'post_type' ) ) ) ) {
		return;
	}

	$options = settings();
	if ( ! $options['bar_enabled'] && ! $options['popup_enabled'] ) {
		return;
	}

	// Eligibility, live prices and campaign dates belong to this request.
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	nocache_headers();

	$bar = in_schedule( $options, 'bar' ) && eligible_for_bar() ? coupon_details( $options['coupon'] ) : null;
	$popup_seen = '1' === ( $_COOKIE[ session_cookie() ] ?? '' );
	$products = ! $popup_seen && in_schedule( $options, 'popup' ) ? campaign_products( $options ) : array();
	if ( ! $bar && ! $products ) {
		return;
	}

	add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_assets' );
	if ( $bar ) {
		add_action( 'wp_body_open', static function () use ( $bar, $options ) {
			render_bar( $bar, $options['bar_text'] );
		}, 5 );
	}
	if ( $products ) {
		add_action( 'wp_footer', static function () use ( $products, $options ) {
			render_popup( $products, $options );
		} );
	}
}
