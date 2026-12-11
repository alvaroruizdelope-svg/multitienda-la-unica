<?php

namespace LaUnica\CatalogoReal;

defined( 'ABSPATH' ) || exit;

function manifest(): array {
	$data = json_decode( file_get_contents( __DIR__ . '/data/catalog.json' ), true, 512, JSON_THROW_ON_ERROR );
	if ( ! is_array( $data ) || ! $data ) {
		throw new \RuntimeException( 'El paquete del catálogo no contiene productos.' );
	}
	return $data;
}

function read_state(): array {
	return wp_parse_args( (array) get_option( STATE, array() ), array(
		'completed' => array(),
		'created'   => array(),
		'demos'     => array(),
		'log'       => array(),
	) );
}

function save_state( array $state ): void {
	update_option( STATE, $state, false );
}

function checked( $value ) {
	if ( is_wp_error( $value ) ) {
		throw new \RuntimeException( $value->get_error_message() );
	}
	if ( ! $value ) {
		throw new \RuntimeException( 'WordPress no pudo guardar el cambio.' );
	}
	return $value;
}

function lookup( string $sku ): int {
	$id = wc_get_product_id_by_sku( $sku );
	if ( $id ) {
		return $id;
	}
	// WooCommerce excluye la papelera de su búsqueda normal por SKU.
	$ids = get_posts( array(
		'post_type' => array( 'product', 'product_variation' ), 'post_status' => 'trash',
		'posts_per_page' => 1, 'fields' => 'ids', 'meta_key' => '_sku', 'meta_value' => $sku,
	) );
	return (int) ( $ids[0] ?? 0 );
}

function entries( array $family ): array {
	return count( $family['items'] ) > 1 ? array_merge( array( $family ), $family['items'] ) : $family['items'];
}

function preflight( array $catalog ): array {
	$errors = array();
	$skus   = array();
	$rows   = array();
	foreach ( $catalog as $family ) {
		foreach ( entries( $family ) as $entry ) {
			$sku = $entry['sku'];
			if ( isset( $skus[ $sku ] ) ) {
				$errors[] = "SKU repetido en el paquete: $sku.";
			}
			$skus[ $sku ] = true;
			$id = lookup( $sku );
			if ( $id && $sku !== get_post_meta( $id, SOURCE, true ) ) {
				$errors[] = "El SKU $sku ya pertenece al producto #$id.";
			}
			if ( $id && 'trash' === get_post_status( $id ) ) {
				$errors[] = "El SKU $sku está en la papelera (#$id). Restáuralo antes de reanudar.";
			}
			if ( ! $id ) {
				$existing = get_posts( array(
					'post_type' => 'product', 'post_status' => array( 'publish', 'private', 'draft', 'pending', 'future' ),
					'title' => trim( $entry['name'] ), 'fields' => 'ids', 'posts_per_page' => 1,
				) );
				if ( $existing ) {
					$errors[] = "Revisa un producto existente con el nombre «{$entry['name']}» (#{$existing[0]}).";
				}
			}
		}
		foreach ( $family['items'] as $item ) {
			$file = __DIR__ . '/data/images/' . $item['photo'];
			if ( isset( $rows[ $item['row'] ] ) || ! preg_match( '/^\d{2}\.jpg$/D', $item['photo'] ) ||
				! is_readable( $file ) || hash_file( 'sha256', $file ) !== $item['sha256'] ) {
				$errors[] = "Fila {$item['row']}: referencia duplicada o fotografía dañada.";
			}
			$rows[ $item['row'] ] = true;
			if ( '' !== $item['price'] && ! preg_match( '/^\d+\.\d{2}$/D', $item['price'] ) ) {
				$errors[] = "Fila {$item['row']}: importe de origen inválido.";
			}
		}
	}
	return $errors;
}

function term_id( string $name, string $taxonomy, int $parent = 0 ): int {
	$found = term_exists( $name, $taxonomy, $parent );
	if ( $found ) {
		return (int) $found['term_id'];
	}
	$created = checked( wp_insert_term( $name, $taxonomy, array( 'parent' => $parent ) ) );
	return (int) $created['term_id'];
}

function origin(): \WC_Product_Attribute {
	$id = wc_attribute_taxonomy_id_by_name( 'origen' );
	if ( ! $id ) {
		$id = checked( wc_create_attribute( array( 'name' => 'Origen', 'slug' => 'origen', 'type' => 'select', 'has_archives' => true ) ) );
	}
	if ( ! taxonomy_exists( 'pa_origen' ) ) {
		checked( register_taxonomy( 'pa_origen', 'product', array( 'public' => false ) ) );
	}
	$term = get_term_by( 'slug', 'colombia', 'pa_origen' );
	$attribute = new \WC_Product_Attribute();
	$attribute->set_id( $id );
	$attribute->set_name( 'pa_origen' );
	$attribute->set_options( array( $term ? (int) $term->term_id : term_id( 'Colombia', 'pa_origen' ) ) );
	$attribute->set_visible( true );
	return $attribute;
}

function media( array $item ): int {
	$ids = get_posts( array(
		'post_type' => 'attachment', 'post_status' => 'inherit', 'posts_per_page' => 1,
		'fields' => 'ids', 'meta_key' => '_la_unica_real_photo', 'meta_value' => $item['sha256'],
	) );
	if ( $ids ) {
		$id = (int) $ids[0];
		if ( ! is_file( get_attached_file( $id ) ) ) {
			throw new \RuntimeException( "Falta el fichero del adjunto #$id. Restáuralo antes de reintentar." );
		}
		if ( ! wp_get_attachment_metadata( $id ) ) {
			require_once ABSPATH . 'wp-admin/includes/image.php';
			wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, get_attached_file( $id ) ) );
		}
		return $id;
	}
	$file = __DIR__ . '/data/images/' . $item['photo'];
	$upload = wp_upload_bits( strtolower( $item['sku'] ) . '.jpg', null, checked( file_get_contents( $file ) ) );
	if ( $upload['error'] ) {
		throw new \RuntimeException( $upload['error'] );
	}
	$id = wp_insert_attachment( array(
		'post_title' => $item['name'], 'post_mime_type' => 'image/jpeg', 'post_status' => 'inherit',
		'meta_input' => array( '_la_unica_real_photo' => $item['sha256'], '_wp_attachment_image_alt' => $item['name'] ),
	), $upload['file'], 0, true );
	if ( is_wp_error( $id ) || ! $id ) {
		wp_delete_file( $upload['file'] );
		checked( $id );
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	return (int) $id;
}

function revision( int $id ): string {
	$post = get_post( $id );
	if ( ! $post ) {
		return '';
	}
	// WooCommerce puede sincronizar precios derivados y fechas del padre al guardar variantes.
	// Compara los campos editables y las asignaciones, sin depender de esa fecha.
	$fields = array( $post->post_status, $post->post_title, $post->post_name, $post->post_content, $post->post_excerpt, $post->post_parent, $post->menu_order );
	$keys = array( '_sku', '_regular_price', '_sale_price', '_sale_price_dates_from', '_sale_price_dates_to',
		'_manage_stock', '_stock', '_backorders', '_tax_status', '_tax_class', '_weight', '_length', '_width', '_height',
		'_thumbnail_id', '_product_image_gallery', '_product_attributes', '_default_attributes', '_purchase_note',
		'_virtual', '_downloadable', '_global_unique_id', 'attribute_variedad' );
	if ( ! has_term( 'variable', 'product_type', $id ) ) {
		$keys[] = '_stock_status';
	}
	foreach ( $keys as $key ) {
		$fields[] = get_post_meta( $id, $key, true );
	}
	foreach ( array( 'product_cat', 'product_tag', 'pa_origen', 'product_visibility', 'product_shipping_class' ) as $taxonomy ) {
		$terms = taxonomy_exists( $taxonomy ) ? wp_get_object_terms( $id, $taxonomy, array( 'fields' => 'slugs' ) ) : array();
		if ( is_array( $terms ) ) {
			sort( $terms );
		}
		$fields[] = $terms;
	}
	return hash( 'sha256', serialize( $fields ) );
}

function remember( array &$state, string $family, int $id ): void {
	if ( ! isset( $state['created'][ $family ][ $id ] ) ) {
		$state['created'][ $family ][ $id ] = revision( $id );
		save_state( $state );
	}
}

function prepare_reference( \WC_Product $product, array $item ): void {
	$product->set_sku( $item['sku'] );
	$product->set_name( $item['name'] );
	$product->set_description( $item['description'] );
	$product->set_regular_price( $item['price'] );
	$product->set_image_id( media( $item ) );
	$product->add_meta_data( SOURCE, $item['sku'], true );
	$product->add_meta_data( '_la_unica_real_row', $item['row'], true );
	$product->add_meta_data( '_la_unica_real_name', $item['name'], true );
	$product->add_meta_data( '_la_unica_real_gross_eur', $item['price'], true );
}

function import_family( array $family, array &$state, \WC_Product_Attribute $origin ): void {
	$sku      = $family['sku'];
	$items    = $family['items'];
	$variable = count( $items ) > 1;
	$id       = lookup( $sku );
	if ( ! $id ) {
		$product  = $variable ? new \WC_Product_Variable() : new \WC_Product_Simple();
		$category = 0;
		foreach ( $family['categories'] as $name ) {
			$category = term_id( $name, 'product_cat', $category );
		}
		$product->set_status( 'draft' );
		$product->set_category_ids( array( $category ) );
		$attributes = array( $origin );
		if ( $variable ) {
			$product->set_sku( $sku );
			$product->set_name( $family['name'] );
			$product->set_image_id( media( $items[0] ) );
			$product->add_meta_data( SOURCE, $sku, true );
			$variation = new \WC_Product_Attribute();
			$variation->set_name( 'Variedad' );
			$variation->set_options( array_map( 'trim', array_column( $items, 'name' ) ) );
			$variation->set_visible( true );
			$variation->set_variation( true );
			$attributes[] = $variation;
		} else {
			prepare_reference( $product, $items[0] );
		}
		$product->set_attributes( $attributes );
		$id = checked( $product->save() );
	}
	remember( $state, $sku, $id );
	if ( $variable ) {
		if ( 'draft' !== get_post_status( $id ) ) {
			throw new \RuntimeException( "La familia $sku ya se ha editado o publicado. Revisa el producto #$id antes de continuar." );
		}
		foreach ( $items as $item ) {
			$child = lookup( $item['sku'] );
			if ( ! $child ) {
				$product = new \WC_Product_Variation();
				$product->set_parent_id( $id );
				$product->set_status( 'private' );
				$product->set_attributes( array( 'variedad' => trim( $item['name'] ) ) );
				prepare_reference( $product, $item );
				$child = checked( $product->save() );
			} elseif ( wp_get_post_parent_id( $child ) !== (int) $id ) {
				throw new \RuntimeException( "La variante {$item['sku']} pertenece a otra familia." );
			}
			remember( $state, $sku, $child );
		}
	}
	$state['completed'][ $sku ] = $id;
	$state['log'][] = "$sku preparado (#$id).";
	save_state( $state );
}

function demonstrations(): array {
	$products = array();
	foreach ( DEMO_SKUS as $suffix ) {
		$id = wc_get_product_id_by_sku( 'LUNICA-DEMO-' . $suffix );
		if ( $id ) {
			$products[] = wc_get_product( $id );
		}
	}
	return array_filter( $products );
}

function retire( array &$state ): void {
	foreach ( demonstrations() as $product ) {
		$id = $product->get_id();
		if ( isset( $state['demos'][ $id ] ) || 'publish' !== $product->get_status() ) {
			continue;
		}
		$state['demos'][ $id ] = array( 'status' => 'publish', 'revision' => '' );
		save_state( $state );
		checked( wp_update_post( array( 'ID' => $id, 'post_status' => 'draft' ), true ) );
		$state['demos'][ $id ]['revision'] = revision( $id );
		$state['log'][] = "Demostración #$id retirada a borradores.";
		save_state( $state );
	}
}

function rollback( array &$state ): void {
	if ( ! EMPTY_TRASH_DAYS ) {
		throw new \RuntimeException( 'La papelera está desactivada. Actívala antes de revertir para conservar los registros importados.' );
	}
	foreach ( $state['created'] as $sku => $items ) {
		foreach ( $items as $id => $modified ) {
			if ( 'trash' === get_post_status( $id ) ) {
				continue;
			}
			if ( ! get_post_meta( $id, SOURCE, true ) || ! in_array( get_post_status( $id ), array( 'draft', 'private' ), true ) ||
				$modified !== revision( $id ) ) {
				$state['log'][] = "$sku omitido al revertir: el producto #$id se editó o cambió de estado.";
				continue 2;
			}
		}
		foreach ( array_reverse( array_keys( $items ) ) as $id ) {
			if ( 'trash' !== get_post_status( $id ) ) {
				checked( wp_trash_post( $id ) );
			}
		}
		unset( $state['completed'][ $sku ], $state['created'][ $sku ] );
		$state['log'][] = "$sku enviado a la papelera.";
		save_state( $state );
	}
	foreach ( $state['demos'] as $id => $original ) {
		if ( 'draft' === get_post_status( $id ) && $original['revision'] === revision( $id ) ) {
			checked( wp_update_post( array( 'ID' => $id, 'post_status' => $original['status'] ), true ) );
			unset( $state['demos'][ $id ] );
			$state['log'][] = "Demostración #$id restaurada.";
			save_state( $state );
		} else {
			$state['log'][] = "Demostración #$id omitida al revertir: el estado o la fecha de edición ya no coincide.";
		}
	}
	save_state( $state );
}
