<?php
/**
 * Plugin Name: La Única – Fotos del catálogo
 * Description: Sustituye y restaura exclusivamente las imágenes principales del catálogo real por SKU.
 * Version: 1.0.0
 * Requires PHP: 8.2
 * Requires Plugins: woocommerce
 */

namespace LaUnica\FotosCatalogo;

defined( 'ABSPATH' ) || exit;

const STATE = 'la_unica_fotos_catalogo_v1';
const BATCH_SIZE = 8;

require_once __DIR__ . '/photos.php';
if ( is_admin() ) {
	require_once __DIR__ . '/admin.php';
}
