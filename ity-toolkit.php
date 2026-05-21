<?php
/**
 * Plugin Name: ITY Toolkit
 * Plugin URI: https://codeity.pl/ity-toolkit
 * Description: Custom toolkit for WordPress enhancements and optimizations.
 * Version: 1.0
 * Author: Codeity.pl
 * Author URI: https://codeity.pl
 */

if ( ! defined('ABSPATH') ) exit;

define('ITY_PATH', plugin_dir_path(__FILE__));

require_once __DIR__ . '/inc/Core/Plugin.php';

ITY\Core\Plugin::instance();
