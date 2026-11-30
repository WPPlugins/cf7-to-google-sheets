<?php
/**
 * Functions to handle form events
 *
 * @since		1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
* Returns the saved Sheet Monkey form URL for a CF7 form, or an empty string.
* @since 1.1.0
*/
function sheetmonkey_get_form_action( $form_id ) {
	$settings = get_post_meta( $form_id, 'sheet-monkey-settings', true );
	if ( is_array( $settings ) && ! empty( $settings['form-action'] ) ) {
		return (string) $settings['form-action'];
	}
	return '';
}

/**
* Saves the plugin settings for the form
* @since 1.0
*/
function save_sheetmonkey_settings( $contact_form ) {
	// CF7 verifies its own nonce and capability before firing wpcf7_after_save.
	$form_action = '';
	if ( isset( $_POST['sheetmonkey']['form-action'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$form_action = esc_url_raw( trim( wp_unslash( $_POST['sheetmonkey']['form-action'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	}
	update_post_meta( $contact_form->id(), 'sheet-monkey-settings', array(
		'form-action' => $form_action,
	) );
}

/**
* Handles the submission for configured forms and
* sends it to the Sheet Monkey API
* @since 1.0
*/
function sheetmonkey_save_to_google_sheets( $contact_form ) {
	if ( ! $contact_form ) {
		return;
	}

	$form_action = sheetmonkey_get_form_action( $contact_form->id() );
	if ( '' === $form_action ) {
		return;
	}

	$submission = WPCF7_Submission::get_instance();
	if ( ! $submission ) {
		return;
	}

	$fields = $submission->get_posted_data();
	$files  = $submission->uploaded_files();

	if ( empty( $files ) ) {
		wp_safe_remote_post( $form_action, array(
			'body' => $fields,
		) );
		return;
	}

	$boundary = wp_generate_password( 24, false );
	$payload  = '';
	foreach ( $fields as $field_name => $value ) {
		if ( array_key_exists( $field_name, $files ) ) {
			continue;
		}
		if ( is_array( $value ) ) {
			$value = isset( $value[0] ) ? $value[0] : '';
		}
		$payload .= '--' . $boundary . "\r\n";
		$payload .= 'Content-Disposition: form-data; name="' . $field_name . "\"\r\n\r\n";
		$payload .= $value . "\r\n";
	}
	foreach ( $files as $field_name => $file_paths ) {
		// CF7 5.4+ returns an array of paths per field; older versions return a string.
		foreach ( (array) $file_paths as $file_path ) {
			if ( ! is_readable( $file_path ) ) {
				continue;
			}
			$payload .= '--' . $boundary . "\r\n";
			$payload .= 'Content-Disposition: form-data; name="' . $field_name . '"; filename="' . basename( $file_path ) . '"' . "\r\n";
			$payload .= 'Content-Type: ' . sheetmonkey_get_mime_type( $file_path ) . "\r\n";
			$payload .= 'Content-Transfer-Encoding: binary' . "\r\n\r\n";
			$payload .= file_get_contents( $file_path ) . "\r\n"; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		}
	}
	// The closing boundary goes once, after every part.
	$payload .= '--' . $boundary . "--\r\n";

	wp_safe_remote_post( $form_action, array(
		'body'    => $payload,
		'headers' => array(
			'Content-Type' => 'multipart/form-data; boundary=' . $boundary,
		),
	) );
}

/**
* Detects a file's MIME type without requiring the fileinfo extension.
* @since 1.1.0
*/
function sheetmonkey_get_mime_type( $file_path ) {
	if ( function_exists( 'mime_content_type' ) ) {
		$type = mime_content_type( $file_path );
		if ( $type ) {
			return $type;
		}
	}
	$check = wp_check_filetype( $file_path );
	return ! empty( $check['type'] ) ? $check['type'] : 'application/octet-stream';
}
