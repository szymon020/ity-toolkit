<?php

namespace ITY\Admin;

class Admin {

    public function __construct() {

        add_action('admin_menu', [$this, 'menu']);
        add_action('admin_enqueue_scripts', [$this, 'assets']);
    }

    public function menu() {

        add_menu_page(
            'ITY Toolkit',
            'ITY Toolkit',
            'manage_options',
            'ity-toolkit',
            [$this, 'page'],
            'dashicons-admin-tools',
            80
        );
    }

    public function page() {

        require_once plugin_dir_path(__DIR__) . 'Core/Settings.php';

        \ITY\Core\Settings::render();
    }

    public function assets() {

        wp_enqueue_script(
            'ity-admin',
            plugins_url('../../assets/js/admin.js', __FILE__),
            [],
            time(),
            true
        );

        wp_localize_script('ity-admin', 'ityToolkit', [
            'restUrl' => rest_url('ity/v1/toggle'),
            'nonce'   => wp_create_nonce('wp_rest')
        ]);

        wp_enqueue_style(
            'ity-admin',
            plugins_url('../../assets/css/admin.css', __FILE__),
            [],
            time()
        );
    }
}
