<section class="home-section whatsapp-contact" aria-labelledby="whatsapp-heading">
	<div>
		<h2 id="whatsapp-heading"><?php esc_html_e( 'Estamos cerca de ti', 'multitienda-la-unica' ); ?></h2>
		<p><?php esc_html_e( '¿Tienes dudas sobre nuestros productos o tu pedido? Habla directamente con nosotros.', 'multitienda-la-unica' ); ?></p>
	</div>
	<div class="whatsapp-actions">
		<?php la_unica_whatsapp_link( __( 'Contactar por WhatsApp', 'multitienda-la-unica' ), true ); ?>
		<span><?php echo esc_html( la_unica_whatsapp_number() ); ?></span>
	</div>
</section>
