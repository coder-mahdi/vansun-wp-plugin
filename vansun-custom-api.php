<?php
/**
 * Plugin Name: Vansun Custom API
 * Description: Custom API endpoints and integrations for the Vansun frontend.
 * Version: 0.1.0
 * Author: Vansun
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * Text Domain: vansun-custom-api
 */

if (!defined('ABSPATH')) {
    exit;
}

define('VANSUN_CUSTOM_API_VERSION', '0.1.0');
define('VANSUN_CUSTOM_API_PATH', plugin_dir_path(__FILE__));
define('VANSUN_CUSTOM_API_URL', plugin_dir_url(__FILE__));

require_once VANSUN_CUSTOM_API_PATH . 'includes/class-vansun-custom-api-plugin.php';

function vansun_custom_api_bootstrap(): void
{
    $plugin = new Vansun_Custom_Api_Plugin();
    $plugin->run();
}

vansun_custom_api_bootstrap();
