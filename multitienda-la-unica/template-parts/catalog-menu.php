<?php
/**
 * Menú desplegable del catálogo de WooCommerce.
 *
 * @package Multitienda_La_Unica
 */

defined( 'ABSPATH' ) || exit;

// Una lista de inclusión conserva las subcategorías de un término oculto.
$ids = get_terms( array(
	'taxonomy'   => 'product_cat',
	'fields'     => 'ids',
	'hide_empty' => false,
	'exclude'    => la_unica_hidden_category_ids(),
) );
$categories = $ids && ! is_wp_error( $ids ) ? wp_list_categories( array(
	'taxonomy'         => 'product_cat',
	'title_li'         => '',
	'hide_empty'       => false,
	'include'          => $ids,
	'orderby'          => 'name',
	'order'            => 'ASC',
	'hierarchical'     => true,
	'show_option_none' => '',
	'echo'             => false,
) ) : '';
?>
<details class="catalog-menu">
	<summary>
		<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
		<?php esc_html_e( 'Todo el catálogo', 'multitienda-la-unica' ); ?>
	</summary>
	<nav class="catalog-panel" aria-label="<?php esc_attr_e( 'Catálogo de productos', 'multitienda-la-unica' ); ?>">
		<button type="button" class="catalog-close" hidden><?php esc_html_e( 'Cerrar catálogo', 'multitienda-la-unica' ); ?> <span aria-hidden="true">×</span></button>
		<ul class="catalog-shortcuts">
			<li><a href="<?php echo esc_url( la_unica_shop_url() ); ?>"><?php esc_html_e( 'Todos los productos', 'multitienda-la-unica' ); ?></a></li>
			<?php foreach ( la_unica_origin_links() as $link ) : ?>
				<li><a href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?></a></li>
			<?php endforeach; ?>
			<li><a href="<?php echo esc_url( add_query_arg( 'la_unica_ofertas', '1', la_unica_shop_url() ) ); ?>"><?php esc_html_e( 'Ofertas disponibles', 'multitienda-la-unica' ); ?></a></li>
		</ul>
		<?php if ( trim( $categories ) ) : ?>
			<p class="catalog-label"><?php esc_html_e( 'Categorías de productos', 'multitienda-la-unica' ); ?></p>
			<ul class="catalog-categories">
				<?php echo $categories; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML generado por WordPress. ?>
			</ul>
		<?php endif; ?>
	</nav>
</details>
