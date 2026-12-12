<?php
defined( 'ABSPATH' ) || exit;

$filters = la_unica_catalog_filters();
$order = la_unica_catalog_order( 'lu_orden' );
$items = array( '' => __( 'Todos', 'multitienda-la-unica' ) );
foreach ( $args['categories'] as $term ) {
	$items[ $term->slug ] = $term->name;
}
$parameters = array_filter( $filters, 'strlen' );
unset( $parameters['lu_categoria'] );
if ( 'title' !== $order ) {
	$parameters['lu_orden'] = $order;
}
$url = home_url( '/' );
?>
<nav class="home-category-filters" aria-label="<?php esc_attr_e( 'Filtrar productos por categoría', 'multitienda-la-unica' ); ?>">
	<?php foreach ( $items as $slug => $label ) :
		$query = $slug ? array_merge( $parameters, array( 'lu_categoria' => $slug ) ) : array();
		$link  = $query ? add_query_arg( $query, $url ) : $url;
		?>
		<a href="<?php echo esc_url( $link . '#todos-productos' ); ?>"<?php if ( $slug === $filters['lu_categoria'] ) : ?> aria-current="true"<?php endif; ?>><?php echo esc_html( $label ); ?></a>
	<?php endforeach; ?>
</nav>
<details class="home-catalog-controls"<?php if ( $parameters ) : ?> open<?php endif; ?>>
	<summary><?php esc_html_e( 'Precio, disponibilidad y orden', 'multitienda-la-unica' ); ?></summary>
	<form class="catalog-filter-form" method="get" action="<?php echo esc_url( $url . '#todos-productos' ); ?>">
		<?php if ( $filters['lu_categoria'] ) : ?>
			<input type="hidden" name="lu_categoria" value="<?php echo esc_attr( $filters['lu_categoria'] ); ?>">
		<?php endif; ?>
		<?php get_template_part( 'template-parts/catalog-filter-fields', null, array( 'filters' => $filters, 'order_key' => 'lu_orden' ) ); ?>
		<button class="button-primary" type="submit"><?php esc_html_e( 'Aplicar filtros', 'multitienda-la-unica' ); ?></button>
		<a href="<?php echo esc_url( $url . '#todos-productos' ); ?>"><?php esc_html_e( 'Limpiar filtros', 'multitienda-la-unica' ); ?></a>
	</form>
</details>
