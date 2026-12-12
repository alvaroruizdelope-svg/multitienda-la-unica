<?php get_header(); ?>
<main id="contenido" class="wrap home-content" tabindex="-1">
	<?php get_template_part( 'template-parts/hero-carousel' ); ?>
	<section class="home-section" aria-labelledby="categories-heading">
		<h2 id="categories-heading"><?php esc_html_e( 'Compra por categorías', 'multitienda-la-unica' ); ?></h2>
		<?php $categories = la_unica_main_categories(); ?>
		<?php if ( $categories ) : ?>
			<ul class="category-grid">
				<?php foreach ( $categories as $icon => $category ) :
					$url = get_term_link( $category );
					if ( is_wp_error( $url ) ) {
						continue;
					}
					?>
					<li><a href="<?php echo esc_url( $url ); ?>">
						<?php get_template_part( 'template-parts/category-icon', null, array( 'icon' => $icon ) ); ?>
						<span><?php echo esc_html( $category->name ); ?></span><span aria-hidden="true">→</span>
					</a></li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p class="empty-state"><?php esc_html_e( 'Las categorías aparecerán cuando haya productos publicados en ellas.', 'multitienda-la-unica' ); ?></p>
		<?php endif; ?>
	</section>
	<section id="todos-productos" class="home-section home-catalog" aria-labelledby="all-products-heading">
		<h2 id="all-products-heading"><?php esc_html_e( 'Todos nuestros productos', 'multitienda-la-unica' ); ?></h2>
		<?php if ( function_exists( 'WC' ) ) : ?>
			<?php get_template_part( 'template-parts/home-catalog-filters', null, array( 'categories' => $categories ) ); ?>
		<?php endif; ?>
		<?php echo la_unica_home_products(
			'products',
			array(
				'limit' => -1, 'paginate' => false, 'cache' => false,
				'orderby' => la_unica_catalog_order( 'lu_orden' ),
				'order' => 'date' === la_unica_catalog_order( 'lu_orden' ) ? 'DESC' : 'ASC',
			),
			__( 'No encontramos productos con estos criterios.', 'multitienda-la-unica' ),
			true
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</section>
	<?php $offers = la_unica_home_products( 'sale_products', array() ); ?>
	<?php if ( $offers ) : ?>
		<section id="ofertas" class="home-section" aria-labelledby="offers-heading">
			<h2 id="offers-heading"><?php esc_html_e( 'Ofertas destacadas', 'multitienda-la-unica' ); ?></h2>
			<?php echo $offers; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</section>
	<?php endif; ?>
	<?php $featured = la_unica_home_products( 'products', array( 'visibility' => 'featured' ) ); ?>
	<?php if ( $featured ) : ?>
		<section class="home-section" aria-labelledby="featured-heading">
			<h2 id="featured-heading"><?php esc_html_e( 'Productos destacados', 'multitienda-la-unica' ); ?></h2>
			<?php echo $featured; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</section>
	<?php endif; ?>
	<section class="home-section shop-help" aria-labelledby="help-heading">
		<h2 id="help-heading"><?php esc_html_e( 'Información de compra', 'multitienda-la-unica' ); ?></h2>
		<ul>
			<li><?php esc_html_e( 'Envíos y devoluciones', 'multitienda-la-unica' ); ?></li>
			<li><?php esc_html_e( 'Métodos de pago', 'multitienda-la-unica' ); ?></li>
			<li><a href="<?php echo esc_url( la_unica_contact_url() ); ?>"><?php esc_html_e( 'Atención al cliente', 'multitienda-la-unica' ); ?></a></li>
		</ul>
	</section>
	<?php get_template_part( 'template-parts/whatsapp-contact' ); ?>
</main>
<?php get_footer(); ?>
