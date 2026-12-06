<?php
/**
 * Uninstall juslintek-tables.
 *
 * Removes all plugin options, table posts, and post meta cleanly on SQLite and MySQL.
 */

defined( 'ABSPATH' ) || exit;
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

global $wpdb;

// Remove plugin options (current and legacy prefixes).
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$wpdb->query(
    $wpdb->prepare(
        "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s ESCAPE '!' OR option_name LIKE %s ESCAPE '!'",
        'juslintek!_tables!_%',
        'gratis!_tables!_%'
    )
);

// Remove custom post type data and associated post meta via WordPress API.
do {
    $juslintek_tables_post_ids = get_posts([
        'post_type'      => ['jltek_table', 'gratis_table'],
        'post_status'    => 'any',
        'posts_per_page' => 100,
        'fields'         => 'ids',
        'no_found_rows'  => true,
    ]);
    $juslintek_tables_batch_count = count($juslintek_tables_post_ids);
    foreach ($juslintek_tables_post_ids as $juslintek_tables_post_id) {
        wp_delete_post((int) $juslintek_tables_post_id, true);
    }
} while (100 === $juslintek_tables_batch_count);
