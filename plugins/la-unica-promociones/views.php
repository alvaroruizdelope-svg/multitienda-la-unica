<?php

namespace LaUnica\Promociones;

defined( 'ABSPATH' ) || exit;

function render_bar( array $coupon, string $message ): void {
	?>
	<aside class="lau-promo-bar" aria-label="Promoción de bienvenida">
		<svg aria-hidden="true" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8h18v4H3zm2 4v9h14v-9M12 8v13m0-13H8a2.5 2.5 0 1 1 2.4-3.1L12 8Zm0 0h4a2.5 2.5 0 1 0-2.4-3.1L12 8Z"/></svg>
		<span><?php echo esc_html( bar_message( $coupon, $message ) ); ?></span>
		<button type="button" class="lau-promo-copy" data-lau-copy="<?php echo esc_attr( $coupon['code'] ); ?>" hidden>Copiar código</button>
		<span class="lau-promo-copy-status" role="status"></span>
	</aside>
	<?php
}

function render_popup( array $products, array $options, bool $preview = false ): void {
	$id = $preview ? 'lau-promo-preview-title' : 'lau-promo-title';
	?>
	<dialog class="lau-promo-dialog" aria-labelledby="<?php echo esc_attr( $id ); ?>" data-lau-dialog
		data-delay="<?php echo esc_attr( (string) $options['delay'] ); ?>"
		data-session="<?php echo esc_attr( session_cookie() ); ?>"
		data-path="<?php echo esc_attr( (string) ( wp_parse_url( home_url( '/' ), PHP_URL_PATH ) ?: '/' ) ); ?>"
		<?php if ( $preview ) : ?>data-preview<?php endif; ?>>
		<div class="lau-promo-dialog-head">
			<h2 id="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $options['popup_title'] ); ?></h2>
			<button class="lau-promo-close" type="button" data-lau-close aria-label="Cerrar promoción" autofocus>×</button>
		</div>
		<?php if ( $options['popup_text'] ) : ?>
			<p class="lau-promo-message"><?php echo esc_html( $options['popup_text'] ); ?></p>
		<?php endif; ?>
		<div data-lau-slide></div>
		<?php if ( count( $products ) > 1 ) : ?>
			<div class="lau-promo-controls" aria-label="Navegar por los productos">
				<button type="button" data-lau-back aria-label="Producto anterior">‹</button>
				<div class="lau-promo-indicators">
					<?php foreach ( $products as $index => $product ) : ?>
						<button type="button" data-lau-index="<?php echo esc_attr( (string) $index ); ?>"
							aria-label="<?php echo esc_attr( sprintf( 'Producto %d: %s', $index + 1, $product->get_name() ) ); ?>"><?php echo esc_html( (string) ( $index + 1 ) ); ?></button>
					<?php endforeach; ?>
				</div>
				<button type="button" data-lau-next aria-label="Producto siguiente">›</button>
			</div>
			<span class="lau-promo-sr" role="status" data-lau-slide-status></span>
		<?php endif; ?>
		<button class="lau-promo-continue" type="button" data-lau-close>Continuar comprando</button>
		<?php foreach ( $products as $product ) : ?>
			<template data-lau-product data-name="<?php echo esc_attr( $product->get_name() ); ?>">
				<article class="lau-promo-product">
					<?php if ( $product->get_image_id() && wp_attachment_is_image( $product->get_image_id() ) ) : ?>
						<?php echo wp_get_attachment_image( $product->get_image_id(), 'woocommerce_thumbnail', false, array( 'loading' => 'lazy', 'decoding' => 'async' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php endif; ?>
					<div>
						<h3><?php echo esc_html( $product->get_name() ); ?></h3>
						<?php $description = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $product->get_short_description() ?: $product->get_description() ) ), 25 ); ?>
						<?php if ( $description ) : ?><p><?php echo esc_html( $description ); ?></p><?php endif; ?>
						<div class="lau-promo-price"><?php echo wp_kses_post( campaign_price( $product ) ); ?></div>
						<a class="lau-promo-product-link" href="<?php echo esc_url( $product->get_permalink() ); ?>">Ver producto</a>
					</div>
				</article>
			</template>
		<?php endforeach; ?>
	</dialog>
	<?php
}
