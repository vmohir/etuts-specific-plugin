<?php
/*
Plugin Name: specific plugin for etuts.ir
Description: Etuts specific plugin
*/

// sidebar widgets
include('my-widgets.php');
// setting the default display name for registered users
include('set-user-display-name.php');
// post views count
include('post-views-count.php');
// customizing woocommerce
include('customize-woocommerce.php');
// change wordpress default email address
// include('change-wordpress-default-email-address.php');
// customizing bbpress
include('customize-bbpress.php');
// customizing mycred
include('customize-mycred.php');
// on_new_post_published
include('on-new-pending-post.php');
// on_new_post_published
include('on-new-post-publish.php');
// on_new_comment_published
include('on-new-comment.php');
// publish to channel button
include('publish-to-channel.php');
// add-bbpress-quick-topic-comment-form
include('add-bbpress-quick-topic-comment-form.php');
// bbpress anonymous user subscription
include('bbpress-send-new-replies-to-topic-author.php');
// Shortcodes
include('my-shortcodes.php');
// Dashboard widgets
include('dashboard-widgets.php');

if (is_admin()) {
	// customizing tinymce
	include('customize-tinymce.php');
}

// load language files
function my_plugin_init() {
  load_plugin_textdomain( 'etuts-specific-plugin', false, 'etuts-specific-plugin/languages' );
}
add_action('init', 'my_plugin_init');
?>
