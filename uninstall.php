<?php
/**
 * Uninstall juslintek-cdn.
 *
 * Removes all plugin options cleanly on SQLite and MySQL.
 */

defined( 'ABSPATH' ) || exit;
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

global $wpdb;

// Remove plugin options (current and legacy prefixes).
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$wpdb->query(
    $wpdb->prepare(
        "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s ESCAPE '!' OR option_name LIKE %s ESCAPE '!'",
        'juslintek!_cdn!_%',
        'gratis!_cdn!_%'
    )
);
