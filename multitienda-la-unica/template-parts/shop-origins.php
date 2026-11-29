<?php
/**
 * Navegación por la clasificación comercial de WooCommerce.
 *
 * @package Multitienda_La_Unica
 */

defined( 'ABSPATH' ) || exit;

$links = la_unica_origin_links();

if ( ! $links ) {
	return;
}
?>
<section class="home-section" aria-labelledby="origins-heading">
	<h2 id="origins-heading"><?php esc_html_e( 'Compra por origen', 'multitienda-la-unica' ); ?></h2>
	<p class="origin-description"><?php esc_html_e( 'Explora el catálogo por origen comercial.', 'multitienda-la-unica' ); ?></p>
	<ul class="origin-grid">
		<?php foreach ( $links as $slug => $link ) : ?>
			<li>
				<a class="origin-card origin-card--<?php echo esc_attr( $slug ); ?>" href="<?php echo esc_url( $link['url'] ); ?>">
					<img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/flag-' . $slug . '.svg' ) ); ?>" width="42" height="28" alt="">
					<span><?php echo esc_html( $link['label'] ); ?></span>
					<span class="origin-arrow" aria-hidden="true">→</span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
