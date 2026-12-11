<?php

namespace LaUnica\CatalogoReal;

defined( 'ABSPATH' ) || exit;

function allowed(): bool {
	return current_user_can( 'manage_options' ) && current_user_can( 'manage_woocommerce' ) && current_user_can( 'upload_files' );
}

add_action( 'admin_menu', static function (): void {
	if ( allowed() && class_exists( 'WooCommerce' ) ) {
		add_submenu_page( 'woocommerce', 'Catálogo real de La Única', 'Catálogo real de La Única', 'manage_options', 'la-unica-catalogo-real', __NAMESPACE__ . '\screen' );
	}
} );

function screen(): void {
	if ( ! allowed() ) {
		wp_die( 'No tienes permiso para gestionar el catálogo real.', '', array( 'response' => 403 ) );
	}

	$state = read_state();
	$key   = 'la_unica_real_notice_' . get_current_user_id();
	$notice = get_transient( $key );
	delete_transient( $key );
	$catalog = array();
	try {
		$catalog = manifest();
		$errors = preflight( $catalog );
	} catch ( \Throwable $error ) {
		$errors = array( $error->getMessage() );
	}
	$demos = demonstrations();
	$is_complete = $catalog && count( $state['completed'] ) === count( $catalog );
	?>
	<div class="wrap">
		<h1>Catálogo real de La Única</h1>
		<p>Revisa el paquete y haz una copia de seguridad local antes de importar. El catálogo nuevo se prepara como borrador. Las variantes quedan desactivadas hasta su validación.</p>
		<?php if ( is_array( $notice ) ) : ?>
			<div class="notice <?php echo $notice[0] ? 'notice-error' : 'notice-success'; ?>"><p><?php echo esc_html( $notice[1] ); ?></p></div>
		<?php endif; ?>
		<?php if ( $errors ) : ?>
			<div class="notice notice-error"><p>Corrige estos problemas antes de importar.</p><ul>
				<?php foreach ( $errors as $error ) : ?><li><?php echo esc_html( $error ); ?></li><?php endforeach; ?>
			</ul></div>
		<?php endif; ?>
		<?php if ( 'yes' !== get_option( 'woocommerce_prices_include_tax' ) || 'incl' !== get_option( 'woocommerce_tax_display_shop' ) || 'incl' !== get_option( 'woocommerce_tax_display_cart' ) || 'EUR' !== get_woocommerce_currency() ) : ?>
			<div class="notice notice-warning"><p>Los precios de origen son euros con IVA incluido. Revisa la moneda y cómo se introducen los precios en WooCommerce antes de publicar. El importador conserva los importes originales y los ajustes de la tienda.</p></div>
		<?php endif; ?>
		<p><?php echo esc_html( sprintf( '%d de %d fichas preparadas.', count( $state['completed'] ), count( $catalog ) ) ); ?></p>
		<details open>
			<summary>Revisión previa de productos y fotografías</summary>
			<p>Todas las referencias necesitan ficha fiscal y datos obligatorios verificados. El precio vacío se conserva vacío.</p>
			<table class="widefat striped">
				<thead><tr><th scope="col">Fila</th><th scope="col">Producto</th><th scope="col">Categoría / familia</th><th scope="col">Precio bruto</th><th scope="col">Descripción</th><th scope="col">Foto</th></tr></thead>
				<tbody>
				<?php foreach ( $catalog as $family ) : ?>
					<?php foreach ( $family['items'] as $item ) : ?>
						<tr>
							<td><?php echo esc_html( $item['row'] ); ?></td>
							<td><?php echo esc_html( $item['name'] ); ?></td>
							<td><?php echo esc_html( implode( ' → ', $family['categories'] ) . ( count( $family['items'] ) > 1 ? ' · ' . $family['name'] : '' ) ); ?></td>
							<td><?php echo esc_html( '' === $item['price'] ? 'Pendiente' : $item['price'] . ' €' ); ?></td>
							<td><?php if ( $item['description'] ) : ?><details><summary>Ver descripción original</summary><p><?php echo nl2br( esc_html( $item['description'] ) ); ?></p></details><?php else : ?>Vacía<?php endif; ?></td>
							<td><?php if ( preg_match( '/^\d{2}\.jpg$/D', $item['photo'] ) ) : ?>
								<img width="56" height="56" loading="lazy" alt="<?php echo esc_attr( $item['name'] ); ?>" src="<?php echo esc_url( plugins_url( 'data/images/' . $item['photo'], __FILE__ ) ); ?>">
							<?php endif; ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endforeach; ?>
				</tbody>
			</table>
		</details>
		<?php if ( ! $errors && ! $is_complete ) : ?>
			<?php action_form( 'import', 'Importar siguiente lote', 'He revisado los datos y tengo una copia de seguridad de la base de datos y de wp-content/uploads.' ); ?>
		<?php endif; ?>
		<h2>Productos ficticios identificados</h2>
		<?php if ( ! $demos ) : ?><p>La instalación no contiene los SKU conocidos de la demostración.</p><?php endif; ?>
		<ul>
			<?php foreach ( $demos as $demo ) : ?>
				<li><?php echo esc_html( $demo->get_sku() . ' · ' . $demo->get_name() . ' · ' . $demo->get_status() ); ?></li>
			<?php endforeach; ?>
		</ul>
		<?php if ( $is_complete && $demos ) : ?>
			<?php action_form( 'retire', 'Retirar la demostración', 'Confirmo que quiero pasar a borrador la demostración publicada. Si todavía no hay productos reales aprobados, el catálogo público quedará vacío.' ); ?>
		<?php endif; ?>
		<?php if ( $state['created'] || $state['demos'] ) : ?>
			<?php action_form( 'rollback', 'Revertir la importación', 'Confirmo que quiero mover a la papelera los borradores importados sin editar y restaurar el estado anterior de la demostración cuando siga intacta.' ); ?>
		<?php endif; ?>
		<h2>Registro</h2>
		<ul><?php foreach ( array_reverse( $state['log'] ) as $entry ) : ?><li><?php echo esc_html( $entry ); ?></li><?php endforeach; ?></ul>
	</div>
	<?php
}

function action_form( string $operation, string $label, string $confirmation ): void {
	?>
	<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
		<input type="hidden" name="action" value="lau_real_catalog">
		<input type="hidden" name="operation" value="<?php echo esc_attr( $operation ); ?>">
		<?php wp_nonce_field( 'lau_real_catalog_' . $operation ); ?>
		<p><label><input type="checkbox" name="confirmed" value="1" required> <?php echo esc_html( $confirmation ); ?></label></p>
		<?php submit_button( $label, 'secondary' ); ?>
	</form>
	<?php
}

add_action( 'admin_post_lau_real_catalog', static function (): void {
	if ( ! allowed() || ! class_exists( 'WooCommerce' ) || 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		wp_die( 'No tienes permiso para gestionar el catálogo real.', '', array( 'response' => 403 ) );
	}
	$operation = $_POST['operation'] ?? '';
	if ( ! in_array( $operation, array( 'import', 'retire', 'rollback' ), true ) || '1' !== ( $_POST['confirmed'] ?? '' ) ) {
		wp_die( 'Selecciona y confirma una acción válida.', '', array( 'response' => 400 ) );
	}
	check_admin_referer( 'lau_real_catalog_' . $operation );

	global $wpdb;
	$lock = 'lau_real_catalog_' . md5( DB_NAME . ':' . $wpdb->prefix );
	$result = array( true, 'Hay otra operación en curso o no se pudo adquirir el bloqueo.' );
	if ( '1' === (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 0)', $lock ) ) ) {
		$state = read_state();
		try {
			if ( 'rollback' === $operation ) {
				rollback( $state );
				$result = array( false, 'Reversión ejecutada. Consulta el registro para ver las fichas y demostraciones afectadas.' );
			} else {
				$catalog = manifest();
				if ( 'retire' === $operation ) {
					if ( count( $state['completed'] ) !== count( $catalog ) ) {
						throw new \RuntimeException( 'Termina de preparar el catálogo real antes de retirar la demostración.' );
					}
					retire( $state );
					$result = array( false, 'Retirada ejecutada. Los pedidos y los clientes conservan sus datos.' );
				} else {
					$errors = preflight( $catalog );
					if ( $errors ) {
						throw new \RuntimeException( $errors[0] );
					}
					$pending = array_diff_key( array_column( $catalog, null, 'sku' ), $state['completed'] );
					if ( $pending ) {
						$origin = origin();
						foreach ( array_slice( $pending, 0, 3 ) as $family ) {
							import_family( $family, $state, $origin );
						}
					}
					$result = array( false, 'Lote terminado. Consulta el progreso y repite si quedan fichas pendientes.' );
				}
			}
		} catch ( \Throwable $error ) {
			$state['log'][] = 'Incidencia: ' . $error->getMessage();
			save_state( $state );
			$result = array( true, $error->getMessage() );
		} finally {
			$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
		}
	}
	set_transient( 'la_unica_real_notice_' . get_current_user_id(), $result, MINUTE_IN_SECONDS * 5 );
	wp_safe_redirect( admin_url( 'admin.php?page=la-unica-catalogo-real' ) );
	exit;
} );
