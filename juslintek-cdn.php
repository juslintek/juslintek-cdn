<?php
/**
 * Plugin Name: Juslintek CDN
 * Plugin URI: https://github.com/juslintek/juslintek-cdn
 * Description: Asset URL rewriting, content-hash cache busting, and a one-click CDN purge API (Cloudflare, BunnyCDN, KeyCDN, or webhook).
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 8.1
 * Author: Linas Jusys
 * Author URI: https://github.com/juslintek
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: juslintek-cdn
 */

defined('ABSPATH') || exit;

define('JUSLINTEK_CDN_VERSION', '1.0.0');
define('JUSLINTEK_CDN_FILE', __FILE__);
define('JUSLINTEK_CDN_DIR', plugin_dir_path(__FILE__));
define('JUSLINTEK_CDN_URL', plugin_dir_url(__FILE__));

require_once __DIR__ . '/autoload.php';

add_action('plugins_loaded', function () {
    \Juslintek\CDN\AssetRewriter::init();
    \Juslintek\CDN\PurgeManager::init();

    if (defined('WP_CLI') && WP_CLI) {
        \WP_CLI::add_command('juslintek-cdn', \Juslintek\CDN\CLI\CDNCommand::class);
    }
});

add_action('admin_menu', [\Juslintek\CDN\Settings::class, 'registerMenu']);
add_action('admin_init', [\Juslintek\CDN\Settings::class, 'registerSettings']);
