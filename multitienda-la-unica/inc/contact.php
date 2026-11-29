<?php
/**
 * Canal de atención por WhatsApp.
 *
 * @package Multitienda_La_Unica
 */

defined( 'ABSPATH' ) || exit;

const LA_UNICA_WHATSAPP_DEFAULT = '+34 643 80 08 26';

function la_unica_validate_whatsapp_number( $value ) {
	if ( ! is_string( $value ) ) {
		return null;
	}
	$value = trim( $value );
	return preg_match( '/^\+?[1-9][0-9 -]*[0-9]$/D', $value )
		&& preg_match( '/^[1-9][0-9]{7,14}$/D', preg_replace( '/\D/', '', $value ) )
		? $value : null;
}

function la_unica_whatsapp_number() {
	return la_unica_validate_whatsapp_number( (string) get_theme_mod( 'la_unica_whatsapp_number', LA_UNICA_WHATSAPP_DEFAULT ) ) ?? LA_UNICA_WHATSAPP_DEFAULT;
}

function la_unica_whatsapp_link( $label, $button = false ) {
	$number  = preg_replace( '/\D/', '', la_unica_whatsapp_number() );
	// PHP genera los caracteres UTF-8 antes de aplicar rawurlencode una vez.
	$message = "Hola, me gustar\u{00ED}a recibir informaci\u{00F3}n sobre Multitienda La \u{00DA}nica \u{261D}\u{FE0F}";
	$url     = 'https://wa.me/' . $number . '?text=' . rawurlencode( $message );
	?>
	<a class="whatsapp-link<?php echo $button ? ' button-primary' : ''; ?>" href="<?php echo esc_url( $url ); ?>">
		<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" aria-hidden="true" focusable="false">
			<path d="M20.8 11.8a8.8 8.8 0 0 1-13.1 7.7l-4.5 1.3 1.3-4.4a8.8 8.8 0 1 1 16.3-4.6Z"/>
			<path fill="currentColor" stroke="none" d="M8.3 7.2c.3-.2.8-.2 1-.1l1 2.1c.1.3-.4.8-.8 1.1.5 1.4 1.6 2.6 3.1 3.2.4-.5.8-1.1 1.1-1l2.3 1c.5.3.1 1.4-.3 1.7-1.4 1.2-4.3-.1-6.1-1.9-1.9-1.8-3.2-4.6-1.3-6.1Z"/>
		</svg>
		<span><?php echo esc_html( $label ); ?></span>
	</a>
	<?php
}

function la_unica_customize_contact( $customizer ) {
	$customizer->add_section( 'la_unica_contact', array(
		'title' => __( 'Atención por WhatsApp', 'multitienda-la-unica' ),
	) );
	$customizer->add_setting( 'la_unica_whatsapp_number', array(
		'default'           => LA_UNICA_WHATSAPP_DEFAULT,
		'sanitize_callback' => 'la_unica_validate_whatsapp_number',
		'validate_callback' => static function ( $validity, $value ) {
			if ( null === la_unica_validate_whatsapp_number( $value ) ) {
				$validity->add( 'invalid_number', __( 'Introduce un número internacional válido.', 'multitienda-la-unica' ) );
			}
			return $validity;
		},
	) );
	$customizer->add_control( 'la_unica_whatsapp_number', array(
		'section'     => 'la_unica_contact',
		'label'       => __( 'Número de WhatsApp', 'multitienda-la-unica' ),
		'description' => __( 'Introduce el número internacional con el prefijo del país, por ejemplo +34 643 80 08 26.', 'multitienda-la-unica' ),
		'type'        => 'tel',
	) );
}
add_action( 'customize_register', 'la_unica_customize_contact' );
