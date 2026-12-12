<?php
/**
 * Búsqueda y filtros de la consulta principal de WooCommerce.
 *
 * @package Multitienda_La_Unica
 */

defined( 'ABSPATH' ) || exit;

function la_unica_catalog_meta_query( $existing ) {
	$meta = array( 'relation' => 'AND' );
	if ( $existing ) {
		$meta[] = $existing;
	}
	// WooCommerce usa este filtro en el archivo principal y en sus shortcodes.
	$meta[] = array(
		'relation' => 'OR',
		array( 'key' => '_sku', 'compare' => 'NOT EXISTS' ),
		array( 'key' => '_sku', 'value' => '^LUNICA-DEMO-', 'compare' => 'NOT REGEXP' ),
	);
	return $meta;
}
add_filter( 'woocommerce_product_query_meta_query', 'la_unica_catalog_meta_query', 30 );

function la_unica_hidden_category_ids() {
	static $ids;
	if ( null === $ids ) {
		$terms = get_terms( array(
			'taxonomy'   => 'product_cat',
			'name'       => array( 'Sin categorizar', 'Sin categoría', 'Uncategorized' ),
			'fields'     => 'ids',
			'hide_empty' => false,
		) );
		$ids = is_wp_error( $terms ) ? array() : $terms;
	}
	return $ids;
}

function la_unica_main_categories() {
	static $categories;
	if ( null === $categories ) {
		$terms = taxonomy_exists( 'product_cat' ) ? get_terms( array(
			'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => false,
		) ) : array();
		$roots = array_fill_keys( array( 'alimentacion', 'aperitivos', 'bebidas', 'cuidado-personal' ), null );
		foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
			$key = sanitize_title( $term->name );
			if ( array_key_exists( $key, $roots ) ) {
				$roots[ $key ] = $term;
			}
		}
		$categories = array_filter( $roots );
	}
	return $categories;
}

function la_unica_catalog_input( $key ) {
	$value = $_GET[ $key ] ?? '';
	return is_string( $value ) ? trim( wp_unslash( $value ) ) : '';
}

function la_unica_catalog_stock_options() {
	return array_intersect_key( wc_get_product_stock_status_options(), array_flip( array( 'instock', 'outofstock', 'onbackorder' ) ) );
}

function la_unica_catalog_filters() {
	$filters = array(
		'lu_categoria' => sanitize_title( la_unica_catalog_input( 'lu_categoria' ) ),
		'lu_stock'     => sanitize_key( la_unica_catalog_input( 'lu_stock' ) ),
	);
	if ( '0' === $filters['lu_categoria'] ) {
		$filters['lu_categoria'] = '';
	}
	if ( ! isset( la_unica_catalog_stock_options()[ $filters['lu_stock'] ] ) ) {
		$filters['lu_stock'] = '';
	}
	foreach ( array( 'lu_min', 'lu_max' ) as $key ) {
		$price           = str_replace( ',', '.', la_unica_catalog_input( $key ) );
		$filters[ $key ] = preg_match( '/^[0-9]{1,11}(?:\.[0-9]{1,7})?$/D', $price ) ? $price : '';
	}
	return $filters;
}

function la_unica_catalog_order_options() {
	return array(
		'title'      => __( 'Nombre: de A a Z', 'multitienda-la-unica' ),
		'title-desc' => __( 'Nombre: de Z a A', 'multitienda-la-unica' ),
		'price'      => __( 'Precio: de menor a mayor', 'multitienda-la-unica' ),
		'price-desc' => __( 'Precio: de mayor a menor', 'multitienda-la-unica' ),
		'date'       => __( 'Novedades', 'multitienda-la-unica' ),
		'popularity' => __( 'Popularidad', 'multitienda-la-unica' ),
	);
}

function la_unica_catalog_order( $key ) {
	$order = la_unica_catalog_input( $key );
	return isset( la_unica_catalog_order_options()[ $order ] ) ? $order : 'title';
}
add_filter( 'woocommerce_default_catalog_orderby', static fn() => 'title' );

add_filter( 'woocommerce_get_catalog_ordering_args', static function ( $args, $orderby ) {
	if ( 'relevance' === $orderby && is_search() ) {
		$args['orderby'] = 'title ID';
		$args['order'] = 'ASC';
	}
	return $args;
}, 10, 2 );

function la_unica_catalog_category_query( $existing, $slug ) {
	$tax = array( 'relation' => 'AND' );
	if ( $existing ) {
		$tax[] = $existing;
	}
	if ( $slug ) {
		$tax[] = array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => array( $slug ), 'include_children' => true );
	}
	return $tax;
}

function la_unica_prepare_catalog_query( $query ) {
	if ( ! function_exists( 'WC' ) || is_admin() || ! $query->is_main_query() || $query->is_feed() ) {
		return;
	}
	if ( $query->is_search() && array( 'product' ) === array_values( (array) $query->get( 'post_type' ) ) ) {
		$query->set( 's', sanitize_text_field( $query->get( 's' ) ) );
	}

	// WooCommerce lee el orden directamente del parámetro público.
	if ( ( $query->is_post_type_archive( 'product' ) || $query->is_tax( get_object_taxonomies( 'product' ) ) || $query->is_page( wc_get_page_id( 'shop' ) ) || is_front_page() )
		&& isset( $_GET['orderby'] ) && ! isset( la_unica_catalog_order_options()[ la_unica_catalog_input( 'orderby' ) ] ) ) {
		unset( $_GET['orderby'] );
		$query->set( 'orderby', '' );
	}
}
add_action( 'pre_get_posts', 'la_unica_prepare_catalog_query', 9 );

function la_unica_apply_catalog_filters( $query ) {
	if ( ! $query->is_main_query() || $query->is_feed() ) {
		return;
	}
	// Resuelve el término del archivo antes de añadir taxonomías de filtrado.
	if ( $query->is_tax() ) {
		$query->get_queried_object();
	}
	$filters = la_unica_catalog_filters();
	$query->set( 'la_unica_catalog', $filters );
	$query->set( 'post_status', 'publish' );

	$tax = la_unica_catalog_category_query( $query->get( 'tax_query' ), $filters['lu_categoria'] );
	$visibility = wc_get_product_visibility_term_ids();
	if ( $query->is_search() && ! empty( $visibility['exclude-from-catalog'] ) ) {
		$tax[] = array(
			'taxonomy' => 'product_visibility',
			'field'    => 'term_taxonomy_id',
			'terms'    => array( $visibility['exclude-from-catalog'] ),
			'operator' => 'NOT IN',
		);
	}
	$query->set( 'tax_query', $tax );
}
add_action( 'woocommerce_product_query', 'la_unica_apply_catalog_filters' );

function la_unica_catalog_search_collation( $search, $query ) {
	global $wpdb;
	if ( ! $query->is_search() || ! is_array( $query->get( 'la_unica_catalog' ) ) ) {
		return $search;
	}
	// Mantiene las condiciones y términos de WP, con una colación explícita para los LIKE.
	foreach ( array( 'post_title', 'post_excerpt', 'post_content' ) as $field ) {
		$column = "$wpdb->posts.$field";
		$search = str_replace(
			array( "$column LIKE", "$column NOT LIKE" ),
			array( "CONVERT($column USING utf8mb4) COLLATE utf8mb4_unicode_ci LIKE", "CONVERT($column USING utf8mb4) COLLATE utf8mb4_unicode_ci NOT LIKE" ),
			$search
		);
	}
	$sku = $query->get( 's' );
	if ( '' !== $sku && '-' !== substr( $sku, 0, 1 ) && $search ) {
		$match = preg_replace( '/^\s*AND\s+/i', '', $search, 1 );
		// Aplica la protección de contraseña también a la coincidencia por SKU.
		$password = " AND ($wpdb->posts.post_password = '')";
		$match = preg_replace( '/' . preg_quote( $password, '/' ) . '\s*$/', '', $match );
		$sku_match = $wpdb->prepare(
			"EXISTS (SELECT 1 FROM {$wpdb->wc_product_meta_lookup} AS catalog_sku WHERE catalog_sku.product_id = $wpdb->posts.ID AND catalog_sku.sku LIKE %s)",
			'%' . $wpdb->esc_like( $sku ) . '%'
		);
		return " AND (($match) OR $sku_match)" . ( is_user_logged_in() ? '' : $password );
	}
	return $search;
}
add_filter( 'posts_search', 'la_unica_catalog_search_collation', 10, 2 );

function la_unica_catalog_lookup( $clauses, $query ) {
	global $wpdb;
	$filters = $query->get( 'la_unica_catalog' );
	if ( ! is_array( $filters ) || ( '' === $filters['lu_min'] && '' === $filters['lu_max'] && '' === $filters['lu_stock'] ) ) {
		return $clauses;
	}

	// Índice nativo de WooCommerce con precios de oferta y rangos de productos variables.
	$clauses['join'] .= " INNER JOIN {$wpdb->wc_product_meta_lookup} AS la_unica_lookup ON $wpdb->posts.ID = la_unica_lookup.product_id ";
	$minimum = $filters['lu_min'];
	$maximum = $filters['lu_max'];
	if ( '' !== $minimum && '' !== $maximum && (float) $minimum > (float) $maximum ) {
		list( $minimum, $maximum ) = array( $maximum, $minimum );
	}
	// Sigue el criterio de WooCommerce para importes con impuestos incluidos.
	if ( ( '' !== $minimum || '' !== $maximum ) && wc_tax_enabled() && 'incl' === get_option( 'woocommerce_tax_display_shop' ) && ! wc_prices_include_tax() ) {
		$rates = WC_Tax::get_rates( apply_filters( 'woocommerce_price_filter_widget_tax_class', '' ) );
		foreach ( array( &$minimum, &$maximum ) as &$price ) {
			if ( '' !== $price ) {
				$price -= WC_Tax::get_tax_total( WC_Tax::calc_inclusive_tax( (float) $price, $rates ) );
			}
		}
		unset( $price );
	}
	if ( '' !== $minimum ) {
		$clauses['where'] .= $wpdb->prepare( ' AND la_unica_lookup.max_price >= %f', $minimum );
	}
	if ( '' !== $maximum ) {
		$clauses['where'] .= $wpdb->prepare( ' AND la_unica_lookup.min_price <= %f', $maximum );
	}
	if ( '' !== $filters['lu_stock'] ) {
		$clauses['where'] .= $wpdb->prepare( ' AND la_unica_lookup.stock_status = %s', $filters['lu_stock'] );
	}
	return $clauses;
}
add_filter( 'posts_clauses', 'la_unica_catalog_lookup', 20, 2 );

function la_unica_catalog_robots( $robots ) {
	$filters = get_query_var( 'la_unica_catalog' );
	if ( is_front_page() && function_exists( 'WC' ) && ( array_filter( la_unica_catalog_filters(), 'strlen' ) || 'title' !== la_unica_catalog_order( 'lu_orden' ) ) ) {
		$filters = la_unica_catalog_filters();
	}
	if ( is_array( $filters ) && ( is_search() || array_intersect_key( $_GET, $filters ) || isset( $_GET['orderby'] ) || 'title' !== la_unica_catalog_order( 'lu_orden' ) || la_unica_catalog_input( 'filter_origen' ) || la_unica_catalog_input( 'la_unica_ofertas' ) ) ) {
		unset( $robots['index'] );
		$robots['noindex'] = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'la_unica_catalog_robots' );

function la_unica_catalog_empty() {
	echo '<p class="empty-state">' . esc_html__( 'No encontramos productos con estos criterios.', 'multitienda-la-unica' ) . '</p>';
	la_unica_catalog_back_link();
}

function la_unica_catalog_back_link() {
	printf( '<p><a href="%s">%s</a></p>', esc_url( la_unica_shop_url() ), esc_html__( 'Volver al catálogo completo', 'multitienda-la-unica' ) );
}

function la_unica_keep_search_results( $redirect ) {
	return is_array( get_query_var( 'la_unica_catalog' ) ) ? false : $redirect;
}
add_filter( 'woocommerce_redirect_single_search_result', 'la_unica_keep_search_results' );
