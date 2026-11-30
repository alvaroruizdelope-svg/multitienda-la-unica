<?php
/**
 * Formulario GET para la consulta paginada del catálogo.
 *
 * @package Multitienda_La_Unica
 */

defined( 'ABSPATH' ) || exit;

$filters = get_query_var( 'la_unica_catalog' );
$term    = get_queried_object();
$target  = la_unica_shop_url();

if ( $term instanceof WP_Term ) {
	if ( 'product_cat' === $term->taxonomy && '' === $filters['lu_categoria'] ) {
		$filters['lu_categoria'] = $term->slug;
	} elseif ( 'pa_origen' === $term->taxonomy && '' === $filters['lu_origen'] ) {
		$filters['lu_origen'] = $term->slug;
	} elseif ( ! in_array( $term->taxonomy, array( 'product_cat', 'pa_origen' ), true ) ) {
		$archive_url = get_term_link( $term );
		if ( ! is_wp_error( $archive_url ) ) {
			$target = $archive_url;
		}
	}
}

$origins = taxonomy_exists( 'pa_origen' ) ? get_terms( array( 'taxonomy' => 'pa_origen', 'hide_empty' => false ) ) : array();
if ( is_wp_error( $origins ) ) {
	$origins = array();
}
if ( '' === $filters['lu_origen'] ) {
	$filters['lu_origen'] = sanitize_title( la_unica_catalog_input( 'filter_origen' ) );
}

$route = array();
if ( is_search() ) {
	$target = home_url( '/' );
	$route  = array( 's' => get_search_query( false ), 'post_type' => 'product' );
}

// Un formulario GET sustituye la consulta de su destino. Conserva los permalinks simples.
$query_string = wp_parse_url( $target, PHP_URL_QUERY );
if ( is_string( $query_string ) ) {
	parse_str( $query_string, $url_args );
	$route += array_filter( $url_args, 'is_scalar' );
	$target = explode( '?', $target, 2 )[0];
}

$clean_url = is_search() ? add_query_arg( $route, $target ) : la_unica_shop_url();
if ( '1' === la_unica_catalog_input( 'la_unica_ofertas' ) && is_shop() && ! is_search() ) {
	$route['la_unica_ofertas'] = '1';
}
?>
<aside class="catalog-sidebar" aria-label="<?php esc_attr_e( 'Filtros del catálogo', 'multitienda-la-unica' ); ?>">
	<details class="catalog-filter-panel" open>
		<summary><?php esc_html_e( 'Filtros y ordenación', 'multitienda-la-unica' ); ?></summary>
		<form class="catalog-filter-form" action="<?php echo esc_url( $target ); ?>" method="get">
			<?php foreach ( $route as $key => $value ) : ?>
				<input type="hidden" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $value ); ?>">
			<?php endforeach; ?>

			<label for="lu-category"><?php esc_html_e( 'Categoría', 'multitienda-la-unica' ); ?></label>
			<?php
			wp_dropdown_categories( array(
				'taxonomy'        => 'product_cat',
				'name'            => 'lu_categoria',
				'id'              => 'lu-category',
				'hide_empty'      => false,
				'hierarchical'    => true,
				'value_field'     => 'slug',
				'selected'        => $filters['lu_categoria'],
				'show_option_all' => __( 'Todas las categorías', 'multitienda-la-unica' ),
				'hide_if_empty'   => false,
			) );
			?>

			<?php if ( $origins ) : ?>
				<label for="lu-origin"><?php esc_html_e( 'Origen', 'multitienda-la-unica' ); ?></label>
				<select name="lu_origen" id="lu-origin">
					<option value=""><?php esc_html_e( 'Todos los orígenes', 'multitienda-la-unica' ); ?></option>
					<?php foreach ( $origins as $origin ) : ?>
						<option value="<?php echo esc_attr( $origin->slug ); ?>" <?php selected( $filters['lu_origen'], $origin->slug ); ?>><?php echo esc_html( $origin->name ); ?></option>
					<?php endforeach; ?>
				</select>
			<?php endif; ?>

			<fieldset class="catalog-price-range">
				<legend><?php echo esc_html( sprintf( __( 'Precio (%s)', 'multitienda-la-unica' ), get_woocommerce_currency() ) ); ?></legend>
				<label for="lu-min"><?php esc_html_e( 'Mínimo', 'multitienda-la-unica' ); ?></label>
				<input id="lu-min" name="lu_min" type="number" min="0" step="any" inputmode="decimal" value="<?php echo esc_attr( $filters['lu_min'] ); ?>">
				<label for="lu-max"><?php esc_html_e( 'Máximo', 'multitienda-la-unica' ); ?></label>
				<input id="lu-max" name="lu_max" type="number" min="0" step="any" inputmode="decimal" value="<?php echo esc_attr( $filters['lu_max'] ); ?>">
			</fieldset>

			<label for="lu-stock"><?php esc_html_e( 'Disponibilidad', 'multitienda-la-unica' ); ?></label>
			<select name="lu_stock" id="lu-stock">
				<option value=""><?php esc_html_e( 'Cualquier disponibilidad', 'multitienda-la-unica' ); ?></option>
				<?php foreach ( la_unica_catalog_stock_options() as $status => $label ) : ?>
					<option value="<?php echo esc_attr( $status ); ?>" <?php selected( $filters['lu_stock'], $status ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>

			<label for="lu-sort"><?php esc_html_e( 'Ordenar por', 'multitienda-la-unica' ); ?></label>
			<select name="orderby" id="lu-sort">
				<?php foreach ( la_unica_catalog_order_options() as $value => $label ) : ?>
					<option value="<?php echo esc_attr( $value ); ?>" <?php selected( la_unica_catalog_input( 'orderby' ), $value ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>

			<button class="button-primary" type="submit"><?php esc_html_e( 'Aplicar filtros', 'multitienda-la-unica' ); ?></button>
			<a href="<?php echo esc_url( $clean_url ); ?>"><?php esc_html_e( 'Limpiar filtros', 'multitienda-la-unica' ); ?></a>
		</form>
	</details>
</aside>
