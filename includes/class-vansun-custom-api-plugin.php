<?php

if (!defined('ABSPATH')) {
    exit;
}

class Vansun_Custom_Api_Plugin
{
    public function run(): void
    {
        add_action('rest_api_init', [$this, 'register_routes']);
    }

    public function register_routes(): void
    {
        register_rest_route('vansun/v1', '/health', [
            'methods' => 'GET',
            'callback' => [$this, 'health_check'],
            'permission_callback' => '__return_true',
        ]);
    }

    public function health_check(): WP_REST_Response
    {
        return new WP_REST_Response([
            'ok' => true,
            'plugin' => 'vansun-custom-api',
            'version' => VANSUN_CUSTOM_API_VERSION,
        ], 200);
    }
}
