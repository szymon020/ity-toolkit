<?php

namespace ITY\Features;

class DisableNotices {

	public function __construct()
	{
		add_action('admin_head', function () {
			remove_all_actions('admin_notices');
			remove_all_actions('all_admin_notices');
			remove_all_actions('user_admin_notices');
			remove_all_actions('network_admin_notices');

			if (class_exists('WooCommerce')) {
				remove_all_actions('woocommerce_admin_notices');
			}
		});
	}
}
