<?php
/**
 * Remove plugin settings only when WordPress uninstalls the plugin.
 *
 * @package PaymentMethodHighlighter
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

// Keep everything when the site owner chose to keep the data.
if ( 'yes' === get_option( 'pmh_keep_data' ) ) {
	return;
}

delete_option( 'pmh_options' );

delete_option( 'pmh_keep_data' );
