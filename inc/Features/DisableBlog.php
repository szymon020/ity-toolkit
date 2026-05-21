<?php

namespace ITY\Features;

class DisableBlog {

	public function __construct()
	{
        add_action('admin_menu', function() {
            remove_menu_page('edit.php');
        }, 999);

        add_action('admin_bar_menu', function($wp_admin_bar) {
            $wp_admin_bar->remove_node('new-post');
        }, 999);

        add_action('init', function() {
            remove_post_type_support('post', 'editor');
            remove_post_type_support('post', 'author');
            remove_post_type_support('post', 'thumbnail');
            remove_post_type_support('post', 'excerpt');
            remove_post_type_support('post', 'comments');
            remove_post_type_support('post', 'trackbacks');
            remove_post_type_support('post', 'custom-fields');
            remove_post_type_support('post', 'revisions');
        }, 999);

        add_action('wp_dashboard_setup', function() {
            remove_meta_box('dashboard_quick_press', 'dashboard', 'side');
            remove_meta_box('dashboard_recent_drafts', 'dashboard', 'side');
            remove_meta_box('dashboard_activity', 'dashboard', 'normal');
        }, 999);

        add_action('template_redirect', function() {
            if (
                is_home() ||
                is_single() ||
                is_category() ||
                is_tag() ||
                is_author() ||
                is_date()
            ) {
                wp_redirect(home_url('/'));
                exit;
            }
        });

        add_action('do_feed', function() {
            wp_die('RSS disabled.');
        }, 1);

        add_action('do_feed_rdf', function() {
            wp_die('RSS disabled.');
        }, 1);

        add_action('do_feed_rss', function() {
            wp_die('RSS disabled.');
        }, 1);

        add_action('do_feed_rss2', function() {
            wp_die('RSS disabled.');
        }, 1);

        add_action('do_feed_atom', function() {
            wp_die('RSS disabled.');
        }, 1);

        add_filter('rest_endpoints', function($endpoints) {
            if (isset($endpoints['/wp/v2/posts'])) {
                unset($endpoints['/wp/v2/posts']);
            }

            if (isset($endpoints['/wp/v2/posts/(?P<id>[\d]+)'])) {
                unset($endpoints['/wp/v2/posts/(?P<id>[\d]+)']);
            }

            return $endpoints;
        });

        add_action('admin_enqueue_scripts', function() {
            wp_register_style('custom-admin-hide', false);
            wp_enqueue_style('custom-admin-hide');

            $css = '
                #dashboard_right_now .post-count,
                #dashboard_right_now .comment-count,
                .nav-menus-php label[for="add-post-hide"],
                .control-section.add-post,
                .welcome-icon.welcome-write-blog,
                .users-php .column-posts,
                .options-reading-php #front-static-pages legend + p,
                .options-reading-php .form-table:first-of-type tr:nth-child(2),
                .options-reading-php .form-table:first-of-type tr:nth-child(3),
                .options-reading-php .form-table:first-of-type tr:nth-child(4),
                .options-reading-php label[for="page_for_posts"],
                .options-discussion-php label[for="default_pingback_flag"],
                .options-discussion-php label[for="default_pingback_flag"] + br,
                .options-discussion-php label[for="default_ping_status"],
                .options-discussion-php label[for="default_ping_status"] + br {
                    display: none;
                }
            ';

            wp_add_inline_style('custom-admin-hide', $css);
        });

        add_action('admin_footer', function() {
        ?>
        <script>
        (function() {
            'use strict';

            function hide(el) {
                if (el) el.classList.add('hidden');
            }

            const page = window.location.pathname;

            if (page.includes('index.php')) {

                const comments = document.querySelector('.welcome-icon.welcome-comments');
                if (comments) hide(comments.parentNode);

            }

            if (page.includes('options-writing.php')) {

                const postFormat = document.querySelector("label[for='default_post_format']");
                if (postFormat) hide(postFormat.parentNode.parentNode);

                const category = document.querySelector("label[for='default_category']");
                if (category) hide(category.parentNode.parentNode);

            }

        })();
        </script>
        <?php
        });
    }
}