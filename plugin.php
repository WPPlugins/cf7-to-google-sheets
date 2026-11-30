<?php
/**
 * Plugin Name: Sheet Monkey's Contact Form 7 to Google Sheets
 * Plugin URI: https://sheetmonkey.io
 * Description: A <strong>simple</strong>, <strong>secure</strong> way to connect Contact Form 7 data to Google Sheets. Connect in one step. No codes required.
 * Author: Sheet Monkey
 * Author URI: https://sheetmonkey.io
 * Version: 1.1.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Requires Plugins: contact-form-7
 * Text Domain: cf7-to-google-sheets
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Include utility functions
require_once plugin_dir_path( __FILE__ ) . 'lib/handler.php';
require_once plugin_dir_path( __FILE__ ) . 'lib/interface.php';

/**
* Create/Register menu items for the plugin.
* @since 1.0
*/
function sheetmonkey_register_menu_pages() {
	add_submenu_page( 'wpcf7', 'Google Sheets 🐵', 'Google Sheets 🐵', 'edit_posts', 'sheetmonkey-config', 'sheetmonkey_info_page' );
}

/**
* Adds an editor panel to the CF7 contact form interface
* @since 1.0
*/
function sheetmonkey_editor_panels( $panels ) {
	if ( current_user_can( 'wpcf7_edit_contact_form' ) ) {
		$panels['sheet_monkey'] = array(
			'title'    => __( 'Google Sheets 🐵', 'cf7-to-google-sheets' ),
			'callback' => 'sheetmonkey__editor_panel_google_sheet',
		);
	}
	return $panels;
}

/**
* Registers filters and actions
* @since 1.0
*/
add_filter( 'wpcf7_editor_panels', 'sheetmonkey_editor_panels' );
add_action( 'wpcf7_after_save', 'save_sheetmonkey_settings' );
add_action( 'wpcf7_mail_sent', 'sheetmonkey_save_to_google_sheets' );
add_action( 'admin_menu', 'sheetmonkey_register_menu_pages' );
