<?php
/**
 * Plugin Name: TN Update Controller
 * Description: Select curated plugin collections and manage their updates in one place.
 * Version: 0.10.10
 * Author: Techn
 * Author URI: https://techn.com.au
 * Update URI: https://github.com/cchatterton/tn-update-controller
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Network: true
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: tn-update-controller
 */
if (!defined('ABSPATH')) { exit; }
define('TNUC_VERSION', '0.10.10');
define('TNUC_API_VERSION', 1);
define('TNUC_FILE', __FILE__);
define('TNUC_DIR', __DIR__ . '/');
define('TNUC_CATALOGUE_URL', 'https://raw.githubusercontent.com/cchatterton/tn-update-controller/main/catalogue.json');
foreach (['state', 'catalogue', 'shared-github', 'discovery', 'legacy', 'updates', 'operations', 'actions', 'admin', 'catalog-registry', 'catalog-sources', 'catalog-batch', 'catalog-admin', 'catalog-legacy'] as $tnuc_module) {
    require_once TNUC_DIR . 'functions/' . $tnuc_module . '.php';
}
unset($tnuc_module);
register_activation_hook(__FILE__, 'tnuc_activate');
register_deactivation_hook(__FILE__, 'tnuc_deactivate');
add_action('plugins_loaded', 'tnuc_boot', PHP_INT_MAX);
function tnuc_boot(): void {
    if (!tnuc_available()) { return; }
    // A theme can print output during bootstrap, before admin-ajax.php runs our action.
    // Capture only this controller's request so its response remains valid JSON.
    if (wp_doing_ajax() && isset($_REQUEST['action']) && in_array($_REQUEST['action'], ['tnuc_action', 'tnuc_hub'], true)) {
        ob_start();
        define('TNUC_AJAX_BUFFER_LEVEL', ob_get_level());
    }
    tnuc_suppress_legacy();
    tnuc_hub_suppress_as_legacy();
    add_action('init', 'tnuc_suppress_legacy', -999);
    add_action('init', 'tnuc_hub_suppress_as_legacy', -999);
    add_action('admin_init', 'tnuc_suppress_legacy', -999);
    add_action('admin_init', 'tnuc_hub_suppress_as_legacy', -999);
    add_filter('site_transient_update_plugins', 'tnuc_project_updates', PHP_INT_MAX);
    add_filter('pre_set_site_transient_update_plugins', 'tnuc_project_updates', PHP_INT_MAX);
    add_filter('plugins_api', 'tnuc_plugin_information', PHP_INT_MAX, 3);
    add_filter('plugin_row_meta', 'tnuc_row_meta', PHP_INT_MAX, 4);
    add_filter('plugin_row_meta', 'tnuc_hub_as_row_meta', PHP_INT_MAX, 2);
    add_filter('upgrader_pre_download', 'tnuc_verify_download', 10, 4);
    add_filter('upgrader_source_selection', 'tnuc_verify_source', 20, 4);
    tnuc_migrate_manual_checks();
    tnuc_migrate_catalog_selection();
    add_action('admin_menu', 'tnuc_menu');
    add_action('network_admin_menu', 'tnuc_menu');
    add_action('admin_init', 'tnuc_disable_legacy_plugin_menu_order');
    add_action('admin_init', 'tnuc_redirect_legacy_catalog_page', 1);
    add_action('admin_menu', 'tnuc_finalize_plugin_menus', PHP_INT_MAX);
    add_action('network_admin_menu', 'tnuc_finalize_plugin_menus', PHP_INT_MAX);
    add_action('admin_enqueue_scripts', 'tnuc_hub_assets');
    add_action('admin_post_tnuc_action', 'tnuc_handle_form');
    add_action('admin_post_tnuc_catalog_selection', 'tnuc_hub_save_subscriptions_form');
    add_action('wp_ajax_tnuc_action', 'tnuc_handle_ajax');
    add_action('wp_ajax_tnuc_hub', 'tnuc_hub_ajax');
    add_filter('plugin_action_links_' . plugin_basename(TNUC_FILE), 'tnuc_settings_link');
    add_filter('network_admin_plugin_action_links_' . plugin_basename(TNUC_FILE), 'tnuc_settings_link');
}
