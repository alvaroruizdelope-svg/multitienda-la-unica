<?php
$minimum = function_exists( 'LaUnica\ReglasPedido\minimum' ) ? LaUnica\ReglasPedido\minimum() : 25.0;
?>
<section class="hero-carousel" data-hero-carousel aria-label="<?php esc_attr_e( 'Novedades de la tienda', 'multitienda-la-unica' ); ?>">
	<div class="hero-controls" hidden>
		<button type="button" class="hero-arrow hero-previous" aria-label="<?php esc_attr_e( 'Diapositiva anterior', 'multitienda-la-unica' ); ?>">‹</button>
		<button type="button" class="hero-arrow hero-next" aria-label="<?php esc_attr_e( 'Siguiente diapositiva', 'multitienda-la-unica' ); ?>">›</button>
		<div class="hero-dots" role="group" aria-label="<?php esc_attr_e( 'Elegir diapositiva', 'multitienda-la-unica' ); ?>">
			<button type="button" data-hero-dot aria-controls="hero-compra" aria-current="true" aria-label="<?php esc_attr_e( 'Compra en La Única', 'multitienda-la-unica' ); ?>"></button>
			<button type="button" data-hero-dot aria-controls="hero-envios" aria-label="<?php esc_attr_e( 'Envíos nacionales', 'multitienda-la-unica' ); ?>"></button>
		</div>
		<button type="button" class="hero-pause" aria-pressed="false"><?php esc_html_e( 'Pausar carrusel', 'multitienda-la-unica' ); ?></button>
	</div>
	<div class="hero-slides">
		<section class="hero" id="hero-compra" aria-label="1 de 2">
			<div class="hero-copy">
				<h1><?php esc_html_e( 'Todo lo que necesitas, en un solo lugar.', 'multitienda-la-unica' ); ?></h1>
				<p><?php esc_html_e( 'Descubre nuestros productos y novedades.', 'multitienda-la-unica' ); ?></p>
				<?php if ( function_exists( 'WC' ) ) : ?>
					<a class="button-primary" href="<?php echo esc_url( la_unica_shop_url() ); ?>"><?php esc_html_e( 'Ver productos', 'multitienda-la-unica' ); ?> <span aria-hidden="true">→</span></a>
				<?php endif; ?>
			</div>
			<?php if ( is_readable( get_theme_file_path( '/assets/images/compra.webp' ) ) ) : ?>
				<img class="hero-image" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/compra.webp' ) ); ?>" alt="" width="900" height="600" fetchpriority="high">
			<?php endif; ?>
		</section>
		<section class="hero hero-shipping" id="hero-envios" aria-label="2 de 2">
			<div class="hero-copy">
				<h2><?php esc_html_e( '¡Envíos a nivel nacional!', 'multitienda-la-unica' ); ?></h2>
				<p><?php esc_html_e( 'Envíos a toda España, excepto Canarias.', 'multitienda-la-unica' ); ?></p>
				<?php if ( $minimum > 0 ) : ?>
					<p class="hero-minimum"><strong><?php
						$amount = function_exists( 'wc_price' )
							? html_entity_decode( wp_strip_all_tags( wc_price( $minimum, array(
								'price_format' => '%2$s %1$s',
								'decimals'     => floor( $minimum ) === $minimum ? 0 : wc_get_price_decimals(),
							) ) ), ENT_QUOTES, 'UTF-8' )
							: '25 €';
						/* translators: %s: minimum amount. */
						echo esc_html( sprintf( __( 'Pedidos desde %s (IVA incluido).', 'multitienda-la-unica' ), $amount ) );
					?></strong></p>
				<?php endif; ?>
				<?php if ( function_exists( 'WC' ) ) : ?>
					<a class="button-primary" href="<?php echo esc_url( la_unica_shop_url() ); ?>"><?php esc_html_e( 'Ver catálogo', 'multitienda-la-unica' ); ?> <span aria-hidden="true">→</span></a>
				<?php endif; ?>
			</div>
			<img class="hero-image" src="<?php echo esc_url( get_theme_file_uri( '/assets/images/envios.webp' ) ); ?>" alt="" width="900" height="600" loading="lazy">
		</section>
	</div>
	<p class="screen-reader-text" data-hero-status role="status"></p>
</section>
