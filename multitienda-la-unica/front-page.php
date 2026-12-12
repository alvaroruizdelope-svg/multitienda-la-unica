<?php get_header(); ?>
<main id="contenido" class="wrap home-content" tabindex="-1">
	<?php get_template_part( 'template-parts/hero-carousel' ); ?>
	<section class="home-section" aria-labelledby="categories-heading">
		<h2 id="categories-heading"><?php esc_html_e( 'Compra por categorías', 'multitienda-la-unica' ); ?></h2>
		<?php
		$category_ids = taxonomy_exists( 'product_cat' ) && function_exists( 'WC' ) ? la_unica_colombian_category_ids() : array();
		$categories = $category_ids ? get_terms( array(
			'taxonomy' => 'product_cat',
			'parent' => 0,
			'include' => $category_ids,
			'hide_empty' => false,
			'exclude' => array( (int) get_option( 'default_product_cat' ) ),
		) ) : array();
		?>
		<?php if ( ! is_wp_error( $categories ) && $categories ) : ?>
			<ul class="category-grid">
				<?php foreach ( $categories as $category ) :
					$url = get_term_link( $category );
					if ( is_wp_error( $url ) ) {
						continue;
					}
					$image_id = (int) get_term_meta( $category->term_id, 'thumbnail_id', true );
					?>
					<li><a href="<?php echo esc_url( $url ); ?>">
						<?php if ( $image_id ) : ?>
							<?php echo wp_get_attachment_image( $image_id, 'woocommerce_thumbnail', false, array( 'alt' => '' ) ); ?>
						<?php endif; ?>
						<span><?php echo esc_html( $category->name ); ?></span><span aria-hidden="true">→</span>
					</a></li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p class="empty-state"><?php esc_html_e( 'Las categorías aparecerán cuando haya productos publicados en ellas.', 'multitienda-la-unica' ); ?></p>
		<?php endif; ?>
	</section>
	<section class="home-section" aria-labelledby="all-products-heading">
		<h2 id="all-products-heading"><?php esc_html_e( 'Todos nuestros productos', 'multitienda-la-unica' ); ?></h2>
		<?php la_unica_home_products( 'products', array( 'limit' => 16 ), __( 'El catálogo estará disponible cuando se publiquen los productos.', 'multitienda-la-unica' ) ); ?>
		<?php if ( function_exists( 'WC' ) ) : ?>
			<p><a class="button-primary" href="<?php echo esc_url( la_unica_shop_url() ); ?>"><?php esc_html_e( 'Ver todos los productos', 'multitienda-la-unica' ); ?> <span aria-hidden="true">→</span></a></p>
		<?php endif; ?>
	</section>
	<section id="ofertas" class="home-section" aria-labelledby="offers-heading">
		<h2 id="offers-heading"><?php esc_html_e( 'Ofertas destacadas', 'multitienda-la-unica' ); ?></h2>
		<?php la_unica_home_products( 'sale_products', array(), __( 'En este momento no hay ofertas activas.', 'multitienda-la-unica' ) ); ?>
	</section>
	<section class="home-section" aria-labelledby="featured-heading">
		<h2 id="featured-heading"><?php esc_html_e( 'Productos destacados', 'multitienda-la-unica' ); ?></h2>
		<?php la_unica_home_products( 'products', array( 'visibility' => 'featured' ), __( 'Todavía no hay productos destacados.', 'multitienda-la-unica' ) ); ?>
	</section>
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
