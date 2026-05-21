<?php

namespace ITY\Features;

class DisableThemeUpdates {

    public function __construct() {

        add_filter('pre_site_transient_update_themes', '__return_null');
        add_filter('auto_update_theme', '__return_false');
        remove_all_filters('theme_auto_update_setting_html');
    }
}
