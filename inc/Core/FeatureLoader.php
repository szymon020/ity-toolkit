<?php

namespace ITY\Core;

class FeatureLoader {

	public static function get_features() {

		return [

			'disable_comments' => [
				'class' => 'DisableComments',
				'label' => 'Disable Comments',
				'type'  => 'feature',

				'actions' => [
					[
						'label' => 'Delete Existing Comments',
						'action' => 'delete_comments',
					]
				]
			],

			'disable_revisions' => [
				'class' => 'DisableRevisions',
				'label' => 'Disable Revisions',
				'type'  => 'feature',

				'actions' => [
					[
						'label'	=> 'Delete revisions',
						'action' => 'delete_revisions',
					]
				]
			],

			'disable_blog' => [
				'class'	=> 'DisableBlog',
				'label'	=> 'Disable Blog',
				'type'  => 'feature',
			],

			'disable_autosave' => [
				'class' => 'DisableAutosave',
				'label' => 'Disable Autosave',
				'type'  => 'feature',
			],

			'disable_notices' => [
				'class' => 'DisableNotices',
				'label' => 'Disable Admin Notices',
				'type'  => 'feature',
			],

			'disable_core_updates' => [
				'class' => 'DisableCoreUpdates',
				'label' => 'Disable WordPress Core Updates',
				'type'  => 'feature',
			],

			'disable_plugin_updates' => [
				'class' => 'DisablePluginUpdates',
				'label' => 'Disable Plugin Updates',
				'type'  => 'feature',
			],

			'disable_theme_updates' => [
				'class' => 'DisableThemeUpdates',
				'label' => 'Disable Theme Updates',
				'type'  => 'feature',
			],

			'admin_design' => [
				'class' => 'AdminDesign',
				'label' => 'Admin Design',
				'type'  => 'design',
			],
		];
	}

	public function __construct() {
		add_action('plugins_loaded', [$this, 'load']);
	}

	public function load($type = null) {
		$options = get_option('ity_toolkit_options', []);
		
		foreach ( self::get_features() as $key => $feature ) {
			if ($type !== null && ($feature['type'] ?? 'feature') !== $type) {
				continue;
			}
			
			$value = $options[$key] ?? 0;

			if ( (int) $value !== 1 ) {
				continue;
			}

			$file = plugin_dir_path(dirname(__DIR__)) . 'inc/Features/' . $feature['class'] . '.php';

			if ( file_exists($file) ) {
				require_once $file;

				$class = '\\ITY\\Features\\' . $feature['class'];
				new $class();
			}
		}
	}
}
