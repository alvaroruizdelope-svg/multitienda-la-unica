<?php

namespace LaUnica\FotosCatalogo;

defined( 'ABSPATH' ) || exit;

function allowed(): bool {
	return class_exists( 'WooCommerce' ) && current_user_can( 'manage_options' ) && current_user_can( 'manage_woocommerce' ) && current_user_can( 'upload_files' );
}

function screen_url(): string {
	return admin_url( 'admin.php?page=la-unica-fotos-catalogo' );
}

add_action( 'admin_menu', static function (): void {
	if ( allowed() ) {
		add_submenu_page( 'woocommerce', 'Fotos de La Única', 'Fotos de La Única', 'manage_options', 'la-unica-fotos-catalogo', __NAMESPACE__ . '\screen' );
	}
} );

function screen(): void {
	if ( ! allowed() ) {
		wp_die( 'No tienes permiso para cambiar las fotos del catálogo.', '', array( 'response' => 403 ) );
	}

	$user = get_current_user_id();
	$notice = get_transient( "lu_fotos_notice_$user" );
	delete_transient( "lu_fotos_notice_$user" );
	$state = state();
	try {
		$rows = preview( manifest(), $state );
	} catch ( \Throwable $error ) {
		echo '<div class="notice notice-error"><p>' . esc_html( $error->getMessage() ) . '</p></div>';
		return;
	}

	$plan = array( 'apply' => array(), 'restore' => array() );
	foreach ( $rows as $sku => $row ) {
		if ( $row['action'] && ! current_user_can( 'edit_post', $row['id'] ) ) {
			$rows[ $sku ]['action'] = '';
			$rows[ $sku ]['message'] = 'No tienes permiso para editar esta ficha.';
		} elseif ( $row['action'] ) {
			$plan[ $row['action'] ][ $sku ] = array( 'id' => $row['id'], 'old' => $row['old'] );
		}
	}
	$token = str_replace( '-', '', wp_generate_uuid4() );
	set_transient( "lu_fotos_{$user}_$token", $plan, HOUR_IN_SECONDS );
	?>
	<div class="wrap">
		<h1>Fotos del catálogo real</h1>
		<p>Comprueba las correspondencias por SKU antes de confirmar. Cada lote cambia hasta ocho imágenes principales. Los SKU ausentes, duplicados o con identidad dudosa se omiten.</p>
		<?php if ( is_string( $notice ) ) : ?>
			<div class="notice notice-info"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>
		<p><?php echo esc_html( sprintf( '%d listas para actualizar · %d reversibles · %d incidencias de correspondencia', count( $plan['apply'] ), count( $plan['restore'] ), count( $rows ) - count( $plan['apply'] ) - count( $plan['restore'] ) ) ); ?></p>
		<?php if ( $plan['apply'] ) : ?>
			<?php form( 'apply', $token, 'Actualizar siguiente lote', 'Confirmo las correspondencias y la sustitución de las imágenes principales.' ); ?>
		<?php endif; ?>
		<?php if ( $plan['restore'] ) : ?>
			<?php form( 'restore', $token, 'Revertir siguiente lote', 'Confirmo que quiero recuperar las imágenes anteriores de las fichas que conserven la foto aplicada por el plugin.' ); ?>
		<?php endif; ?>
		<details open>
			<summary>Vista previa de correspondencias</summary>
			<table class="widefat striped">
				<thead><tr><th scope="col">SKU</th><th scope="col">Referencia de origen</th><th scope="col">Ficha encontrada</th><th scope="col">Imagen actual</th><th scope="col">WebP propuesta</th><th scope="col">Estado</th></tr></thead>
				<tbody>
				<?php foreach ( $rows as $sku => $row ) : ?>
					<tr>
						<td><?php echo esc_html( $sku ); ?></td>
						<td><?php echo esc_html( $row['entry']['name'] . ' · fila ' . $row['entry']['row'] ); ?></td>
						<td><?php echo $row['id'] ? esc_html( '#' . $row['id'] ) : '—'; ?></td>
						<td><?php echo $row['old'] ? wp_get_attachment_image( $row['old'], array( 70, 70 ), false, array( 'loading' => 'lazy' ) ) : 'Sin imagen propia'; ?></td>
						<td><?php if ( preg_match( '/^\d{2}\.webp$/D', $row['entry']['file'] ) ) : ?>
							<img width="70" height="70" loading="lazy" alt="<?php echo esc_attr( $row['entry']['name'] ); ?>" src="<?php echo esc_url( plugins_url( 'data/images/' . $row['entry']['file'], __FILE__ ) ); ?>">
						<?php endif; ?></td>
						<td><?php echo esc_html( $row['message'] ); ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		</details>
		<h2>Registro e incidencias</h2>
		<ul><?php foreach ( array_reverse( $state['log'] ) as $event ) : ?>
			<li><?php echo esc_html( $event['time'] . ' · ' . $event['kind'] . ' · ' . $event['message'] ); ?></li>
		<?php endforeach; ?></ul>
	</div>
	<?php
}

function form( string $operation, string $token, string $label, string $confirmation ): void {
	?>
	<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
		<input type="hidden" name="action" value="lau_fotos_catalogo">
		<input type="hidden" name="operation" value="<?php echo esc_attr( $operation ); ?>">
		<input type="hidden" name="plan" value="<?php echo esc_attr( $token ); ?>">
		<?php wp_nonce_field( 'lau_fotos_' . $operation . '_' . $token ); ?>
		<p><label><input type="checkbox" name="confirmed" value="1" required> <?php echo esc_html( $confirmation ); ?></label></p>
		<?php submit_button( $label, 'secondary' ); ?>
	</form>
	<?php
}

add_action( 'admin_post_lau_fotos_catalogo', static function (): void {
	if ( ! allowed() || 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		wp_die( 'No tienes permiso para cambiar las fotos del catálogo.', '', array( 'response' => 403 ) );
	}
	$operation = $_POST['operation'] ?? '';
	$token = $_POST['plan'] ?? '';
	if ( ! in_array( $operation, array( 'apply', 'restore' ), true ) || '1' !== ( $_POST['confirmed'] ?? '' ) ||
		! is_string( $token ) || ! preg_match( '/^[a-f0-9]{32}$/D', $token ) ) {
		wp_die( 'Confirma la operación desde la vista previa.', '', array( 'response' => 400 ) );
	}
	check_admin_referer( 'lau_fotos_' . $operation . '_' . $token );
	global $wpdb;
	$user = get_current_user_id();
	$key  = "lu_fotos_{$user}_$token";
	$lock = 'lu_fotos_' . md5( DB_NAME . ':' . $wpdb->prefix );
	$notice = 'Hay otra operación en curso o no se pudo adquirir el bloqueo.';
	if ( '1' === (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 0)', $lock ) ) ) {
		try {
			$plan = get_transient( $key );
			delete_transient( $key );
			if ( ! is_array( $plan ) || empty( $plan[ $operation ] ) ) {
				throw new \RuntimeException( 'Esta vista previa ya se usó o caducó. Revisa la nueva antes de continuar.' );
			}
			$authorized = array_filter( $plan[ $operation ], static fn( $row ) => current_user_can( 'edit_post', $row['id'] ) );
			$state = state();
			$count = execute( $operation, $authorized, manifest(), $state );
			$notice = sprintf( 'Lote terminado: %d cambios aplicados. Revisa las incidencias y continúa si quedan imágenes pendientes.', $count );
		} catch ( \Throwable $error ) {
			$notice = $error->getMessage();
		} finally {
			$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
		}
	}
	set_transient( "lu_fotos_notice_$user", $notice, 5 * MINUTE_IN_SECONDS );
	wp_safe_redirect( screen_url() );
	exit;
} );
