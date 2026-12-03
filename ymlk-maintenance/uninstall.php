<?php
// Remove YMLK Maintenance settings when the plugin is deleted.
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;
delete_option( 'ymlkm_settings' );
delete_option( 'ymlkm_subscribers' );
