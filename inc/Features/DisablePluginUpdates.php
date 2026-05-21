<?php

namespace ITY\Features;

class DisablePluginUpdates {

    public function __construct() {

        add_filter('pre_site_transient_update_plugins', '__return_null');
        add_filter('auto_update_plugin', '__return_false');
        remove_all_filters('plugin_auto_update_setting_html');
    }
}
