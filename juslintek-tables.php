<?php
/**
 * Plugin Name: Juslintek Tables
 * Plugin URI: https://github.com/juslintek/juslintek-tables
 * Description: Data tables block. Sortable, searchable, responsive.
 * Version: 1.0.0
 * Requires at least: 6.4
 * Requires PHP: 8.1
 * Author: Linas Jusys
 * Author URI: https://github.com/juslintek
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: juslintek-tables
 *
 * @package Juslintek\Tables
 */

defined('ABSPATH') || exit;

define('JUSLINTEK_TABLES_VERSION', '1.0.0');
define('JUSLINTEK_TABLES_FILE', __FILE__);
define('JUSLINTEK_TABLES_DIR', plugin_dir_path(__FILE__));
define('JUSLINTEK_TABLES_URL', plugin_dir_url(__FILE__));

require_once __DIR__ . '/autoload.php';

add_action('init', [\Juslintek\Tables\TableBlock::class, 'register']);
add_shortcode('juslintek-table', [\Juslintek\Tables\TableBlock::class, 'shortcode']);
add_shortcode('gratis-table', [\Juslintek\Tables\TableBlock::class, 'shortcode']);

add_action('add_meta_boxes', [\Juslintek\Tables\MetaBox::class, 'register']);
add_action('save_post_' . \Juslintek\Tables\TableBlock::POST_TYPE, [\Juslintek\Tables\MetaBox::class, 'save'], 10, 2);

add_action('admin_menu', [\Juslintek\Tables\Settings::class, 'register_menu']);
add_action('admin_init', [\Juslintek\Tables\Settings::class, 'register_settings']);

add_action('plugins_loaded', function () {
    if (defined('WP_CLI') && WP_CLI) {
        \WP_CLI::add_command('juslintek-tables', \Juslintek\Tables\CLI\TablesCommand::class);
    }
});
