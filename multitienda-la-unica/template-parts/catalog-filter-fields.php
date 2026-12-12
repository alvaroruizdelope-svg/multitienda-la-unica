<?php
defined( 'ABSPATH' ) || exit;
$filters = $args['filters'];
?>
<fieldset class="catalog-price-range">
	<legend><?php echo esc_html( sprintf( __( 'Precio (%s)', 'multitienda-la-unica' ), get_woocommerce_currency() ) ); ?></legend>
	<label for="lu-min"><?php esc_html_e( 'Mínimo', 'multitienda-la-unica' ); ?></label>
	<input id="lu-min" name="lu_min" type="number" min="0" step="any" inputmode="decimal" value="<?php echo esc_attr( $filters['lu_min'] ); ?>">
	<label for="lu-max"><?php esc_html_e( 'Máximo', 'multitienda-la-unica' ); ?></label>
	<input id="lu-max" name="lu_max" type="number" min="0" step="any" inputmode="decimal" value="<?php echo esc_attr( $filters['lu_max'] ); ?>">
</fieldset>

<label for="lu-stock"><?php esc_html_e( 'Disponibilidad', 'multitienda-la-unica' ); ?></label>
<select name="lu_stock" id="lu-stock">
	<option value=""><?php esc_html_e( 'Cualquier disponibilidad', 'multitienda-la-unica' ); ?></option>
	<?php foreach ( la_unica_catalog_stock_options() as $status => $label ) : ?>
		<option value="<?php echo esc_attr( $status ); ?>" <?php selected( $filters['lu_stock'], $status ); ?>><?php echo esc_html( $label ); ?></option>
	<?php endforeach; ?>
</select>

<label for="lu-sort"><?php esc_html_e( 'Ordenar por', 'multitienda-la-unica' ); ?></label>
<select name="<?php echo esc_attr( $args['order_key'] ); ?>" id="lu-sort">
	<?php foreach ( la_unica_catalog_order_options() as $value => $label ) : ?>
		<option value="<?php echo esc_attr( $value ); ?>" <?php selected( la_unica_catalog_order( $args['order_key'] ), $value ); ?>><?php echo esc_html( $label ); ?></option>
	<?php endforeach; ?>
</select>
