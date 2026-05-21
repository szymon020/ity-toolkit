<?php

namespace ITY\Features;

class DisableComments {

	public function __construct()
	{
		add_filter('manage_posts_columns', function($columns) {
			unset($columns['comments']);
			return $columns;
		}, 999);

		add_action('admin_menu', function() {
			remove_menu_page('edit-comments.php');
			remove_submenu_page('options-general.php', 'options-discussion.php');
		}, 999);

		add_action('admin_bar_menu', function($wp_admin_bar) {
			$wp_admin_bar->remove_node('comments');
		}, 999);

		add_action('init', function() {
			$post_types = get_post_types([], 'names');

			foreach ($post_types as $type) {
				remove_post_type_support($type, 'comments');
				remove_post_type_support($type, 'trackbacks');
			}
		}, 100);

		add_action('admin_init', function () {
			global $pagenow;

			if (in_array($pagenow, ['options-discussion.php', 'edit-comments.php'], true)) {
				wp_redirect(admin_url());
				exit;
			}
		});

		add_filter('comments_open', '__return_false');
		add_filter('pings_open', '__return_false');
		add_filter('comments_array', '__return_empty_array');

		add_filter('rest_allow_anonymous_comments', '__return_false');
	}
}