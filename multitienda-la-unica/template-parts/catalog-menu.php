<?php
/**
 * Menú desplegable del catálogo de WooCommerce.
 *
 * @package Multitienda_La_Unica
 */

defined( 'ABSPATH' ) || exit;

$terms = get_terms( array(
	'taxonomy' => 'product_cat', 'hide_empty' => false, 'exclude' => la_unica_hidden_category_ids(),
	'orderby' => 'name', 'order' => 'ASC',
) );
$children = array();
foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
	$children[ $term->parent ][] = $term;
}
$render_term = static function ( $term ) use ( &$render_term, $children ) {
	$url = get_term_link( $term );
	if ( is_wp_error( $url ) ) {
		return;
	}
	?>
	<li>
		<?php if ( ! empty( $children[ $term->term_id ] ) ) : ?>
			<details class="catalog-subcategories">
				<summary><?php echo esc_html( $term->name ); ?></summary>
				<ul class="children">
					<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( sprintf( __( 'Ver todo en %s', 'multitienda-la-unica' ), $term->name ) ); ?></a></li>
					<?php foreach ( $children[ $term->term_id ] as $child ) { $render_term( $child ); } ?>
				</ul>
			</details>
		<?php else : ?>
			<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $term->name ); ?></a>
		<?php endif; ?>
	</li>
	<?php
};
?>
<details class="catalog-menu">
	<summary>
		<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
		<?php esc_html_e( 'Todo el catálogo', 'multitienda-la-unica' ); ?>
	</summary>
	<nav class="catalog-panel" aria-label="<?php esc_attr_e( 'Catálogo de productos', 'multitienda-la-unica' ); ?>">
		<button type="button" class="catalog-close" hidden><?php esc_html_e( 'Cerrar catálogo', 'multitienda-la-unica' ); ?> <span aria-hidden="true">×</span></button>
		<ul class="catalog-shortcuts">
			<li><a href="<?php echo esc_url( la_unica_shop_url() ); ?>"><?php esc_html_e( 'Ver todos los productos', 'multitienda-la-unica' ); ?></a></li>
			<?php foreach ( la_unica_main_categories() as $term ) { $render_term( $term ); } ?>
		</ul>
	</nav>
</details>
