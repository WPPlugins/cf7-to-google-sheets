<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * Everything in uninstall.php will be executed when user decides to delete the plugin.
 * @since		1.0
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Delete database settings
 *
 * @since		1.0
 */
delete_option( 'sheet_monkey' );
delete_post_meta_by_key( 'sheet-monkey-settings' );
