<?php
defined( 'ABSPATH' ) || exit;

$icons = array(
	'alimentacion' => 'M5 10h14l-2 9H7l-2-9Zm3 0 4-6 4 6M10 13v3m4-3v3',
	'aperitivos' => 'M6 4h12l-1 3 1 11-2 2H8l-2-2L7 7 6 4Zm1 3h10m-9 9h8m-7-4h6',
	'bebidas' => 'M10 4h4v4l3 4v7H7v-7l3-4V4Zm0 4h4m-7 6h10m-5-11h2',
	'cuidado-personal' => 'M10 7V4h5m-7 3h8v3l2 3v6H6v-6l2-3V7Zm-2 6h12m-8 3h4',
);
?>
<svg class="category-icon" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
	<path d="<?php echo esc_attr( $icons[ $args['icon'] ] ); ?>"/>
</svg>
