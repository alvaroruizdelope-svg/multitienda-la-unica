<?php

namespace LaUnica\FotosCatalogo;

defined( 'ABSPATH' ) || exit;

function manifest(): array {
	$rows = json_decode( file_get_contents( __DIR__ . '/data/photos.json' ), true, 512, JSON_THROW_ON_ERROR );
	$indexed = array_column( $rows, null, 'sku' );
	if ( 70 !== count( $rows ) || count( $indexed ) !== count( $rows ) ) {
		throw new \RuntimeException( 'El manifiesto de fotografías está incompleto o contiene SKU duplicados.' );
	}
	return $indexed;
}

function state(): array {
	return wp_parse_args( (array) get_option( STATE, array() ), array( 'images' => array(), 'log' => array() ) );
}

function save( array $state ): void {
	update_option( STATE, $state, false );
}

function log_event( array &$state, string $kind, string $message ): void {
	$state['log'][] = array( 'time' => current_time( 'mysql' ), 'kind' => $kind, 'message' => $message );
	$state['log']   = array_slice( $state['log'], -300 );
	save( $state );
}

function product_for_sku( string $sku ): \WC_Product {
	$ids = get_posts( array(
		'post_type' => array( 'product', 'product_variation' ), 'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
		'meta_key' => '_sku', 'meta_value' => $sku, 'fields' => 'ids', 'posts_per_page' => 2,
	) );
	$product = 1 === count( $ids ) ? wc_get_product( $ids[0] ) : false;
	if ( ! $product || 'trash' === $product->get_status() ) {
		throw new \RuntimeException( count( $ids ) > 1 ? 'SKU duplicado en WooCommerce.' : 'SKU ausente o en la papelera.' );
	}
	$source = $product->get_meta( '_la_unica_real_source' );
	if ( $sku !== $product->get_sku() || ( '' !== $source && $sku !== $source ) ) {
		throw new \RuntimeException( 'El identificador del catálogo no coincide.' );
	}
	return $product;
}

function target( array $entry, array $catalog ): \WC_Product {
	$product = product_for_sku( $entry['sku'] );
	if ( ! $product->is_type( $entry['kind'] ) ) {
		throw new \RuntimeException( 'El tipo de producto no coincide.' );
	}
	if ( $product->is_type( 'variation' ) ) {
		$parent = product_for_sku( $entry['parent'] );
		if ( ! $parent->is_type( 'variable' ) || $parent->get_id() !== $product->get_parent_id() ||
			trim( $entry['name'] ) !== ( $product->get_attributes()['variedad'] ?? '' ) ) {
			throw new \RuntimeException( 'La familia o el nombre de la variedad no coincide.' );
		}
	} elseif ( trim( $product->get_name( 'edit' ) ) !== trim( $entry['name'] ) ) {
		throw new \RuntimeException( 'El nombre de la ficha no coincide.' );
	}
	if ( isset( $entry['cover'] ) ) {
		// El padre conserva como portada la referencia inicial de su familia.
		target( $catalog[ $entry['cover'] ], $catalog );
	}
	return $product;
}

function photo_path( array $entry ): string {
	if ( ! preg_match( '/^\d{2}\.webp$/D', $entry['file'] ) ) {
		throw new \RuntimeException( 'Nombre de fotografía no válido.' );
	}
	$path = __DIR__ . '/data/images/' . $entry['file'];
	if ( ! is_readable( $path ) || hash_file( 'sha256', $path ) !== $entry['sha256'] ) {
		throw new \RuntimeException( 'La fotografía falta o está dañada.' );
	}
	return $path;
}

function thumbnail( int $id ): int {
	return (int) get_post_meta( $id, '_thumbnail_id', true );
}

function attachment_available( int $id ): bool {
	return wp_attachment_is_image( $id ) && is_file( get_attached_file( $id ) ) && (bool) wp_get_attachment_url( $id );
}

function media( array $entry ): int {
	$ids = get_posts( array(
		'post_type' => 'attachment', 'post_status' => 'inherit', 'posts_per_page' => 1,
		'fields' => 'ids', 'meta_key' => '_la_unica_fotos_webp_hash', 'meta_value' => $entry['sha256'],
	) );
	if ( $ids ) {
		$id = (int) $ids[0];
		if ( attachment_available( $id ) ) {
			return $id;
		}
		throw new \RuntimeException( "No se encuentra el archivo del adjunto #$id." );
	}

	$path = photo_path( $entry );
	$upload = wp_upload_bits( 'la-unica-real-' . $entry['file'], null, file_get_contents( $path ) );
	if ( $upload['error'] ) {
		throw new \RuntimeException( $upload['error'] );
	}
	$id = wp_insert_attachment( array(
		'post_title' => $entry['name'], 'post_mime_type' => 'image/webp', 'post_status' => 'inherit',
		'meta_input' => array( '_la_unica_fotos_webp_hash' => $entry['sha256'], '_wp_attachment_image_alt' => $entry['name'] ),
	), $upload['file'], 0, true );
	if ( is_wp_error( $id ) || ! $id ) {
		wp_delete_file( $upload['file'] );
		throw new \RuntimeException( is_wp_error( $id ) ? $id->get_error_message() : 'No se pudo guardar el adjunto.' );
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	return (int) $id;
}

function write_thumbnail( \WC_Product $product, int $from, int $to ): void {
	$id = $product->get_id();
	if ( thumbnail( $id ) !== $from ) {
		throw new \RuntimeException( 'La imagen actual cambió desde la revisión.' );
	}
	if ( $from !== $to ) {
		if ( $to ) {
			if ( ! attachment_available( $to ) ) {
				throw new \RuntimeException( "El adjunto #$to no está disponible." );
			}
			update_post_meta( $id, '_thumbnail_id', $to, $from );
		} else {
			delete_post_meta( $id, '_thumbnail_id', $from );
		}
	}
	if ( thumbnail( $id ) !== $to ) {
		throw new \RuntimeException( 'WordPress no pudo guardar la nueva imagen.' );
	}
	wc_delete_product_transients( $product->get_parent_id() ?: $id );
	\WC_Cache_Helper::invalidate_cache_group( 'product_' . $id );
	if ( $product->get_parent_id() ) {
		\WC_Cache_Helper::invalidate_cache_group( 'product_' . $product->get_parent_id() );
	}
}

function preview( array $catalog, array $state ): array {
	$rows = array();
	foreach ( $catalog as $sku => $entry ) {
		$row = array( 'entry' => $entry, 'action' => '', 'message' => '', 'id' => 0, 'old' => 0 );
		try {
			$product = target( $entry, $catalog );
			$row['id'] = $product->get_id();
			$row['old'] = thumbnail( $row['id'] );
			$record = $state['images'][ $sku ] ?? null;
			if ( $record && $record['id'] !== $row['id'] ) {
				throw new \RuntimeException( 'El SKU apunta a otra ficha desde la última actualización.' );
			}
			if ( $record && 'restored' !== $record['status'] && $row['old'] === $record['new'] ) {
				$row['action'] = 'restore';
				$row['message'] = 'Actualizada; se puede revertir.';
			} elseif ( $record && 'restored' !== $record['status'] &&
				( ! in_array( $record['status'], array( 'pending', 'restoring' ), true ) || $row['old'] !== $record['old'] ) ) {
				throw new \RuntimeException( 'La imagen cambió fuera del plugin; se conserva el cambio manual.' );
			} else {
				photo_path( $entry );
				$row['action'] = 'apply';
				$row['message'] = 'Lista para actualizar.';
			}
		} catch ( \Throwable $error ) {
			$row['message'] = $error->getMessage();
		}
		$rows[ $sku ] = $row;
	}
	return $rows;
}

function execute( string $operation, array $plan, array $catalog, array &$state ): int {
	$success = 0;
	foreach ( array_slice( $plan, 0, BATCH_SIZE, true ) as $sku => $expected ) {
		try {
			$entry = $catalog[ $sku ];
			$product = target( $entry, $catalog );
			$id = $product->get_id();
			$old = thumbnail( $id );
			if ( $id !== $expected['id'] || $old !== $expected['old'] ) {
				throw new \RuntimeException( 'La ficha o su imagen cambió desde la revisión. Recarga la vista previa.' );
			}
			$record = $state['images'][ $sku ] ?? null;
			if ( 'restore' === $operation ) {
				if ( ! $record || $id !== $record['id'] || $old !== $record['new'] || 'restored' === $record['status'] ) {
					throw new \RuntimeException( 'La sustitución ya no coincide con el registro.' );
				}
				// Conserva el valor anterior si hubo una edición manual o falta el adjunto original.
				$state['images'][ $sku ]['status'] = 'restoring';
				save( $state );
				write_thumbnail( $product, $old, $record['old'] );
				$state['images'][ $sku ]['status'] = 'restored';
				log_event( $state, 'Reversión', "$sku (#$id): #$old → #{$record['old']}." );
			} else {
				if ( $record && ( $id !== $record['id'] || ! in_array( $record['status'], array( 'restored', 'pending', 'restoring' ), true ) || ( 'restored' !== $record['status'] && $old !== $record['old'] ) ) ) {
					throw new \RuntimeException( 'Este SKU ya se procesó o cambió. Revisa el registro.' );
				}
				$new = media( $entry );
				$state['images'][ $sku ] = array( 'id' => $id, 'old' => $old, 'new' => $new, 'status' => 'pending' );
				save( $state );
				write_thumbnail( $product, $old, $new );
				$state['images'][ $sku ]['status'] = 'applied';
				log_event( $state, 'Actualización', "$sku (#$id): #$old → #$new." );
			}
			++$success;
		} catch ( \Throwable $error ) {
			log_event( $state, 'Incidencia', "$sku: " . $error->getMessage() );
		}
	}
	return $success;
}
