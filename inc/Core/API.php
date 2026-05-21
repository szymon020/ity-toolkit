<?php

namespace ITY\Core;

class API {

	public function __construct()
	{
		add_action('rest_api_init', [$this, 'routes']);
	}

	public function routes()
	{
		register_rest_route('ity/v1', '/toggle', [
			'methods'  => 'POST',
			'callback' => [$this, 'toggle'],
			'permission_callback' => function () {
				return current_user_can('manage_options');
			}
		]);

		register_rest_route('ity/v1', '/action', [
			'methods'  => 'POST',
			'callback' => [$this, 'action'],
			'permission_callback' => function () {
				return current_user_can('manage_options');
			}
		]);
	}

	public function toggle($request)
	{
		$params = $request->get_json_params();

		$key   = sanitize_text_field($params['key']);
		$value = ! empty($params['value']);

		$options = get_option('ity_toolkit_options', []);
		$options[$key] = $value ? 1 : 0;

		update_option('ity_toolkit_options', $options);
		wp_cache_delete('ity_toolkit_options', 'options');

		return [
			'success' => true,
			'key'     => $key,
			'value'   => $value
		];
	}

	public function action($request)
	{
		$params = $request->get_json_params();

		$action = sanitize_text_field($params['action']);

		switch ($action) {

			case 'delete_comments':

				global $wpdb;

				$wpdb->query("
					DELETE FROM {$wpdb->comments}
				");

				$wpdb->query("
					DELETE FROM {$wpdb->commentmeta}
				");

				wp_cache_flush();

				return [
					'success' => true
				];

			case 'delete_revisions':

				global $wpdb;

				$wpdb->query("
					DELETE FROM {$wpdb->posts}
					WHERE post_type = 'revision'
				");

				wp_cache_flush();

				return [
					'success' => true
				];
		}

		return [
			'success' => false
		];
	}
}
