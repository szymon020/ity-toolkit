<?php

namespace ITY\Core;

class Plugin {

    private static $instance = null;

    public static function instance() {

        if ( self::$instance === null ) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function __construct() {

        $this->load_core();
        $this->load_admin();
    }

    private function load_core() {

        require_once __DIR__ . '/API.php';
        require_once __DIR__ . '/Settings.php';
        require_once __DIR__ . '/FeatureLoader.php';
        require_once __DIR__ . '/Updater.php';

        new API();
        new Settings();
        new FeatureLoader();
        new Updater();
    }

    private function load_admin() {

        require_once __DIR__ . '/../Admin/Admin.php';

        new \ITY\Admin\Admin();
    }
}
