<?php
/**
 * Plugin Name: La Única – Catálogo real
 * Description: Revisión e importación local del catálogo entregado por Alejandro.
 * Version: 1.0.0
 * Requires PHP: 8.2
 * Requires Plugins: woocommerce
 */

namespace LaUnica\CatalogoReal;

defined( 'ABSPATH' ) || exit;

const STATE = 'la_unica_real_catalog_state';
const SOURCE = '_la_unica_real_source';
const DEMO_SKUS = array( 'CERVEZA', 'AGUA', 'COLA', 'PATATAS-SAL', 'PATATAS-LIMA', 'PATATAS-AJI' );

require_once __DIR__ . '/import.php';

if ( is_admin() ) {
	require_once __DIR__ . '/admin.php';
}

// WooCommerce compone el título de la variante durante el guardado.
add_filter( 'woocommerce_product_variation_title', static function ( $title, \WC_Product_Variation $variation ) {
	$original = $variation->get_meta( '_la_unica_real_name', true );
	return is_string( $original ) && '' !== $original && trim( $original ) === ( $variation->get_attributes()['variedad'] ?? '' )
		? $original : $title;
}, 10, 2 );
