<?php

namespace ITY\Features;

class DisableCoreUpdates {

    public function __construct() {

        add_filter('automatic_updater_disabled', '__return_true');

        add_filter('pre_site_transient_update_core', '__return_null');

        remove_action('wp_version_check', 'wp_version_check');
        remove_action('admin_init', '_maybe_update_core');
    }
}
