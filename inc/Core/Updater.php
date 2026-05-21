<?php

namespace ITY\Core;

class Updater {

	private $plugin_slug = 'ity-toolkit/ity-toolkit.php';
	private $version;
	private $update_url;

	public function __construct() {

		$this->version = '1.0'; // current version pluginu
		$this->update_url = 'https://codeity.pl/ity-toolkit/info.json';

		add_filter('pre_set_site_transient_update_plugins', [$this, 'check_update']);
		add_filter('plugins_api', [$this, 'plugin_info'], 10, 3);
	}

	public function check_update($transient) {

		if ( empty($transient->checked) ) {
			return $transient;
		}

		$remote = $this->get_remote();

		if ( ! $remote ) {
			return $transient;
		}

		if ( version_compare($this->version, $remote->version, '<') ) {

			$transient->response[$this->plugin_slug] = (object) [
				'slug'        => 'ity-toolkit',
				'plugin'      => $this->plugin_slug,
				'new_version' => $remote->version,
				'url'         => 'https://codeity.pl/ity-toolkit',
				'package'     => $remote->download_url
			];
		}

		return $transient;
	}

	public function plugin_info($result, $action, $args) {

		if ( $action !== 'plugin_information' ) {
			return $result;
		}

		if ( $args->slug !== 'ity-toolkit' ) {
			return $result;
		}

		$remote = $this->get_remote();

		if ( ! $remote ) {
			return $result;
		}

		return (object) [
			'name'          => 'ITY Toolkit',
			'version'       => $remote->version,
			'author'        => 'Codeity.pl',
			'download_link' => $remote->download_url,
			'sections'      => [
				'description' => 'Custom WordPress optimization toolkit',
				'changelog'   => $remote->changelog ?? ''
			]
		];
	}

	private function get_remote() {

		$request = wp_remote_get($this->update_url);

		if ( is_wp_error($request) ) {
			return false;
		}

		$body = wp_remote_retrieve_body($request);

		return json_decode($body);
	}
}
