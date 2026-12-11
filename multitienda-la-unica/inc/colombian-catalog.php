<?php
/**
 * Selección pública del catálogo colombiano.
 *
 * @package Multitienda_La_Unica
 */

defined( 'ABSPATH' ) || exit;

function la_unica_colombian_tax_query( $existing ) {
	$tax = array( 'relation' => 'AND' );
	if ( $existing ) {
		$tax[] = $existing;
	}
	$tax[] = array( 'taxonomy' => 'pa_origen', 'field' => 'slug', 'terms' => array( 'colombia' ) );
	return $tax;
}

add_filter( 'woocommerce_product_query_tax_query', 'la_unica_colombian_tax_query', 30 );
add_filter( 'woocommerce_shortcode_products_query', static function ( $args ) {
	$args['tax_query'] = la_unica_colombian_tax_query( $args['tax_query'] ?? array() );
	return $args;
}, 30 );

function la_unica_colombian_product( $id ) {
	$parent = wp_get_post_parent_id( $id );
	return has_term( 'colombia', 'pa_origen', $parent ?: $id );
}

add_filter( 'woocommerce_product_is_visible', static function ( $visible, $id ) {
	return $visible && ( is_admin() || la_unica_colombian_product( $id ) );
}, 30, 2 );

function la_unica_colombian_purchasable( $available, $product ) {
	return $available && ( ( is_admin() && ! wp_doing_ajax() ) || la_unica_colombian_product( $product->get_id() ) );
}
add_filter( 'woocommerce_is_purchasable', 'la_unica_colombian_purchasable', 30, 2 );
add_filter( 'woocommerce_variation_is_purchasable', 'la_unica_colombian_purchasable', 30, 2 );

add_action( 'template_redirect', static function () {
	if ( ! function_exists( 'is_product' ) ) {
		return;
	}
	if ( ( is_product() && ! la_unica_colombian_product( get_queried_object_id() ) )
		|| is_tax( 'pa_origen', 'espana' )
		|| ( is_array( get_query_var( 'la_unica_catalog' ) ) && 'espana' === la_unica_catalog_input( 'filter_origen' ) ) ) {
		wp_safe_redirect( la_unica_shop_url() );
		exit;
	}
} );

function la_unica_colombian_category_ids() {
	global $wpdb;
	static $ids;
	if ( isset( $ids ) ) {
		return $ids;
	}
	$origin = taxonomy_exists( 'pa_origen' ) ? get_term_by( 'slug', 'colombia', 'pa_origen' ) : false;
	$ids = array();
	if ( ! $origin ) {
		return $ids;
	}

	// Consulta las asignaciones de categorías sin cargar todos los productos.
	$visibility = wc_get_product_visibility_term_ids();
	$hidden = array( (int) ( $visibility['exclude-from-catalog'] ?? 0 ) );
	if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
		$hidden[] = (int) ( $visibility['outofstock'] ?? 0 );
	}
	$hidden = implode( ',', $hidden );
	$direct_ids = $wpdb->get_col( $wpdb->prepare(
		"SELECT DISTINCT category.term_id
		FROM {$wpdb->term_relationships} AS origin
		INNER JOIN {$wpdb->posts} AS product ON product.ID = origin.object_id
		INNER JOIN {$wpdb->term_relationships} AS rel ON rel.object_id = origin.object_id
		INNER JOIN {$wpdb->term_taxonomy} AS category ON category.term_taxonomy_id = rel.term_taxonomy_id
		WHERE origin.term_taxonomy_id = %d AND category.taxonomy = 'product_cat'
		AND product.post_type = 'product' AND product.post_status = 'publish'
		AND NOT EXISTS (SELECT 1 FROM {$wpdb->term_relationships} AS hidden
			WHERE hidden.object_id = product.ID AND hidden.term_taxonomy_id IN ($hidden))",
		$origin->term_taxonomy_id
	) );
	foreach ( $direct_ids as $id ) {
		$ids[] = (int) $id;
		foreach ( get_ancestors( (int) $id, 'product_cat', 'taxonomy' ) as $ancestor ) {
			$ids[] = $ancestor;
		}
	}
	return $ids = array_unique( $ids );
}
