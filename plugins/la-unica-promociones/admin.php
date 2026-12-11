<?php

namespace LaUnica\Promociones;

defined( 'ABSPATH' ) || exit;

add_filter( 'option_page_capability_lau_promotions', static function () {
	return CAPABILITY;
} );

add_action( 'admin_init', static function () {
	register_setting( 'lau_promotions', OPTION, array( 'type' => 'array', 'sanitize_callback' => __NAMESPACE__ . '\\sanitize_settings' ) );
} );

add_action( 'admin_menu', static function () {
	$hook = add_submenu_page( 'woocommerce', 'Promociones La Única', 'Promociones La Única', CAPABILITY, 'lau-promotions', __NAMESPACE__ . '\\admin_page' );
	add_action( 'load-' . $hook, static function () {
		add_action( 'admin_enqueue_scripts', static function () {
			enqueue_assets();
			wp_enqueue_script( 'lau-promotions-admin', plugins_url( 'assets/admin.js', __FILE__ ), array(), VERSION, true );
			wp_localize_script( 'lau-promotions-admin', 'lauPromoSearch', array(
				'url' => admin_url( 'admin-ajax.php' ),
				'nonce' => wp_create_nonce( 'lau_promo_products' ),
			) );
		} );
	} );
} );

add_action( 'wp_ajax_lau_promo_products', static function () {
	if ( ! current_user_can( CAPABILITY ) ) {
		wp_send_json_error( 'No tienes permiso para gestionar promociones.', 403 );
	}
	check_ajax_referer( 'lau_promo_products' );

	$term = isset( $_GET['term'] ) && is_string( $_GET['term'] ) ? sanitize_text_field( wp_unslash( $_GET['term'] ) ) : '';
	$results = array();
	if ( strlen( $term ) >= 2 && strlen( $term ) <= 100 ) {
		$store = \WC_Data_Store::load( 'product' );
		foreach ( $store->search_products( $term, '', false, false, 20 ) as $id ) {
			$product = wc_get_product( $id );
			if ( $product && ! $product->is_type( 'variation' ) && has_term( 'colombia', 'pa_origen', $product->get_id() ) ) {
				$results[] = array( 'id' => $product->get_id(), 'name' => product_label( $product ) );
			}
		}
	}
	wp_send_json_success( $results );
} );

function input_text( array $input, string $key ): string {
	$value = $input[ $key ] ?? null;
	return ( is_string( $value ) || is_int( $value ) ) ? sanitize_text_field( (string) $value ) : '';
}

function sanitize_settings( $input ): array {
	$input = is_array( $input ) ? $input : array();
	$clean = defaults();
	foreach ( array( 'bar', 'popup' ) as $section ) {
		$clean[ $section . '_enabled' ] = in_array( $input[ $section . '_enabled' ] ?? '', array( '1', true ), true );
		$start = input_text( $input, $section . '_start' );
		$end = input_text( $input, $section . '_end' );
		if ( ( $start && ! parse_date( $start ) ) || ( $end && ! parse_date( $end ) ) ||
			( $start && $end && parse_date( $end ) <= parse_date( $start ) ) ) {
			$clean[ $section . '_enabled' ] = false;
			add_settings_error( OPTION, 'lau_promo_dates_' . $section, 'Las fechas deben ser válidas y el fin debe ser posterior al inicio. Corrige el intervalo y vuelve a activar la promoción.' );
		} else {
			$clean[ $section . '_start' ] = $start;
			$clean[ $section . '_end' ] = $end;
		}
	}

	$coupon = absint( input_text( $input, 'coupon' ) );
	$clean['coupon'] = 'shop_coupon' === get_post_type( $coupon ) && 'trash' !== get_post_status( $coupon ) ? $coupon : 0;
	$clean['bar_text'] = input_text( $input, 'bar_text' ) ?: $clean['bar_text'];
	foreach ( array( '{descuento}', '{codigo}' ) as $token ) {
		if ( false === strpos( $clean['bar_text'], $token ) ) {
			$clean['bar_text'] .= ' · ' . $token;
		}
	}
	$clean['popup_title'] = input_text( $input, 'popup_title' ) ?: $clean['popup_title'];
	$clean['popup_text'] = input_text( $input, 'popup_text' );
	$type = input_text( $input, 'campaign' );
	$order = input_text( $input, 'order' );
	$clean['campaign'] = isset( campaign_types()[ $type ] ) ? $type : '';
	if ( '' === $clean['campaign'] && $clean['popup_enabled'] ) {
		$clean['popup_enabled'] = false;
		add_settings_error( OPTION, 'lau_promo_campaign', 'Elige un tipo de promoción disponible antes de activar la ventana.' );
	}
	$clean['order'] = isset( order_types()[ $order ] ) ? $order : $clean['order'];
	$limit = input_text( $input, 'limit' );
	$delay = input_text( $input, 'delay' );
	$clean['limit'] = '' === $limit ? $clean['limit'] : min( 8, max( 1, (int) $limit ) );
	$clean['delay'] = '' === $delay ? $clean['delay'] : min( 120, max( 0, (int) $delay ) );

	$ids = is_array( $input['products'] ?? null ) ? $input['products'] : array();
	foreach ( array_slice( $ids, 0, 40 ) as $id ) {
		if ( ! is_scalar( $id ) || ! ctype_digit( (string) $id ) || (int) $id <= 0 ) {
			continue;
		}
		$product = wc_get_product( (int) $id );
		if ( $product && ! $product->is_type( 'variation' ) && has_term( 'colombia', 'pa_origen', $product->get_id() ) && 'trash' !== $product->get_status() ) {
			$clean['products'][] = $product->get_id();
		}
	}
	$clean['products'] = array_values( array_unique( $clean['products'] ) );

	return $clean;
}

function product_label( \WC_Product $product ): string {
	return $product->get_name() . ( $product->get_sku() ? ' · SKU: ' . $product->get_sku() : '' );
}

function field( string $name, string $label, $value, string $type = 'text', string $help = '', array $bounds = array() ): void {
	?>
	<p class="lau-promo-field">
		<label for="lau-<?php echo esc_attr( $name ); ?>"><strong><?php echo esc_html( $label ); ?></strong></label><br>
		<input id="lau-<?php echo esc_attr( $name ); ?>" name="lau_promotions[<?php echo esc_attr( $name ); ?>]"
			type="<?php echo esc_attr( $type ); ?>" value="<?php echo esc_attr( (string) $value ); ?>"
			<?php if ( $bounds ) : ?> min="<?php echo esc_attr( (string) $bounds[0] ); ?>" max="<?php echo esc_attr( (string) $bounds[1] ); ?>"<?php endif; ?>
			<?php if ( 'text' === $type ) : ?> class="regular-text" maxlength="240"<?php endif; ?>>
		<?php if ( $help ) : ?><br><span class="description"><?php echo esc_html( $help ); ?></span><?php endif; ?>
	</p>
	<?php
}

function select_field( string $name, string $label, array $choices, $value ): void {
	?>
	<p class="lau-promo-field">
		<label for="lau-<?php echo esc_attr( $name ); ?>"><strong><?php echo esc_html( $label ); ?></strong></label><br>
		<select id="lau-<?php echo esc_attr( $name ); ?>" name="lau_promotions[<?php echo esc_attr( $name ); ?>]">
			<?php foreach ( $choices as $key => $text ) : ?>
				<option value="<?php echo esc_attr( (string) $key ); ?>" <?php selected( $value, $key ); ?>><?php echo esc_html( $text ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php
}

function admin_page(): void {
	if ( ! current_user_can( CAPABILITY ) ) {
		wp_die( esc_html( 'No tienes permiso para gestionar promociones.' ) );
	}
	$options = settings();
	$coupons = array( 0 => 'Selecciona un cupón' );
	foreach ( get_posts( array( 'post_type' => 'shop_coupon', 'post_status' => array( 'publish', 'private', 'draft', 'pending', 'future' ), 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) ) as $post ) {
		$details = coupon_details( $post->ID, true );
		if ( $details ) {
			$coupons[ $post->ID ] = $details['code'] . ' · ' . $details['discount'];
		}
	}
	$bar = coupon_details( $options['coupon'], true );
	$products = campaign_products( $options );
	?>
	<div class="wrap lau-promo-admin">
		<h1>Promociones La Única</h1>
		<?php settings_errors( OPTION ); ?>
		<p>Programa la barra de bienvenida y la ventana de productos de forma independiente. Las fechas usan la zona horaria de la tienda (<?php echo esc_html( wp_timezone_string() ); ?>).</p>
		<form action="options.php" method="post">
			<?php settings_fields( 'lau_promotions' ); ?>
			<section aria-labelledby="lau-admin-bar">
				<h2 id="lau-admin-bar">Barra promocional</h2>
				<p><label><input name="lau_promotions[bar_enabled]" type="checkbox" value="1" <?php checked( $options['bar_enabled'] ); ?>> Activar la barra</label></p>
				<?php select_field( 'coupon', 'Cupón de WooCommerce', $coupons, $options['coupon'] ); ?>
				<p class="description">La barra toma el importe y el código del cupón al mostrarlo. Para limitar el canje, marca «Solo primera compra» en el cupón.</p>
				<?php if ( ! class_exists( \LaUnica\PrimeraCompra\History::class ) ) : ?>
					<p class="description">Activa también el plugin «La Única — Cupones de primera compra» para que la barra pueda comprobar la elegibilidad.</p>
				<?php endif; ?>
				<?php
				field( 'bar_text', 'Texto promocional', $options['bar_text'], 'text', 'Usa {descuento} para el importe y {codigo} para el código.' );
				field( 'bar_start', 'Inicio de la barra', $options['bar_start'], 'datetime-local', 'Deja vacío para empezar al activarla.' );
				field( 'bar_end', 'Fin de la barra', $options['bar_end'], 'datetime-local', 'Deja vacío para mantenerla activa.' );
				?>
				<h3>Vista previa de la barra guardada</h3>
				<?php if ( $bar ) : ?>
					<?php render_bar( $bar, $options['bar_text'] ); ?>
				<?php else : ?>
					<p>Selecciona un cupón y guarda para ver la barra.</p>
				<?php endif; ?>
			</section>
			<section aria-labelledby="lau-admin-popup">
				<h2 id="lau-admin-popup">Ventana flotante</h2>
				<p><label><input name="lau_promotions[popup_enabled]" type="checkbox" value="1" <?php checked( $options['popup_enabled'] ); ?>> Activar la ventana</label></p>
				<?php
				field( 'popup_title', 'Título promocional', $options['popup_title'] );
				field( 'popup_text', 'Mensaje promocional', $options['popup_text'], 'text', 'Opcional. Añade solo información que puedas confirmar.' );
				$types = campaign_types();
				if ( ! isset( $types[ $options['campaign'] ] ) ) {
					$types = array( '' => 'Selecciona un tipo de promoción' ) + $types;
					$options['campaign'] = '';
				}
				select_field( 'campaign', 'Tipo de promoción', $types, $options['campaign'] );
				?>
				<div data-lau-picker>
					<label for="lau-product-search"><strong>Seleccionar productos manualmente</strong></label><br>
					<input type="search" id="lau-product-search" class="regular-text" placeholder="Nombre o SKU" maxlength="100">
					<button type="button" class="button" data-lau-search>Buscar</button>
					<p class="description">Busca con dos caracteres como mínimo. Usa las flechas de la lista para cambiar el orden manual.</p>
					<div role="status" data-lau-search-status></div>
					<ul data-lau-results></ul>
					<ol data-lau-chosen>
						<?php foreach ( $options['products'] as $id ) : ?>
							<?php $product = wc_get_product( $id ); ?>
							<?php if ( $product && has_term( 'colombia', 'pa_origen', $product->get_id() ) ) : ?>
								<li>
									<input type="hidden" name="lau_promotions[products][]" value="<?php echo esc_attr( (string) $id ); ?>">
									<span><?php echo esc_html( product_label( $product ) ); ?></span>
									<?php product_buttons(); ?>
								</li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ol>
					<template data-lau-item><li><input type="hidden" name="lau_promotions[products][]"><span></span><?php product_buttons(); ?></li></template>
				</div>
				<?php
				select_field( 'order', 'Orden de los productos', order_types(), $options['order'] );
				field( 'limit', 'Número máximo de productos', $options['limit'], 'number', 'Entre 1 y 8 productos disponibles.', array( 1, 8 ) );
				field( 'delay', 'Tiempo de aparición (segundos)', $options['delay'], 'number', 'Entre 0 y 120 segundos. El valor inicial es 5.', array( 0, 120 ) );
				field( 'popup_start', 'Inicio de la ventana', $options['popup_start'], 'datetime-local', 'Deja vacío para empezar al activarla.' );
				field( 'popup_end', 'Fin de la ventana', $options['popup_end'], 'datetime-local', 'Deja vacío para mantenerla activa.' );
				?>
				<h3>Vista previa de la ventana guardada</h3>
				<?php if ( $products ) : ?>
					<button type="button" class="button" data-lau-preview>Abrir vista previa</button>
					<?php render_popup( $products, $options, true ); ?>
				<?php else : ?>
					<p>Guarda una campaña que tenga productos disponibles para previsualizarla.</p>
				<?php endif; ?>
			</section>
			<?php submit_button( 'Guardar promociones' ); ?>
		</form>
	</div>
	<?php
}

function product_buttons(): void {
	?>
	<button type="button" class="button" data-lau-move="-1" aria-label="Subir producto">↑</button>
	<button type="button" class="button" data-lau-move="1" aria-label="Bajar producto">↓</button>
	<button type="button" class="button" data-lau-remove>Quitar</button>
	<?php
}
