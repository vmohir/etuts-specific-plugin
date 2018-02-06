<?php
/*
Plugin Name: specific plugin for etuts.ir
Plugin URI: http://www.vahid-mohammadi.ir/
Description: A plugin just for etuts.ir. Etuts specific plugin
Version: 1.0
Author: Vahid Mohammadi
Author URI: http://www.vahid-mohammadi.ir/
 */

// utilities
include 'utilities.php';

// sidebar widgets
include 'wordpress-site-widgets.php';
// setting the default display name for registered users
include 'set-user-display-name.php';
// post views count
include 'post-views-count.php';
// customizing woocommerce
include 'customize-woocommerce.php';
// customizing bbpress
include 'customize-bbpress.php';
// customizing mycred
include 'customize-mycred.php';
// on_new_post_published
include 'on-new-pending-post.php';
// on_new_post_published
include 'on-new-post-publish.php';
// on_new_comment_published
include 'on-new-comment.php';
// publish to channel button
include 'publish-to-channel.php';
// add-bbpress-quick-topic-comment-form
include 'add-bbpress-quick-topic-comment-form.php';
// bbpress anonymous user subscription
include 'bbpress-send-new-replies-to-topic-author.php';
// Shortcodes
include 'my-shortcodes.php';
// customize-wordpress-admin
include 'customize-wordpress-admin.php';
// Dashboard widgets
include 'dashboard-widgets.php';
// User custom profile
include 'customize-user-profiles.php';
// Custom Registeration
include 'wordpress-registeration-form.php';
// email templates:
// include 'wordpress-email.php';
// include 'email-temp/email-footer.php';
// include 'email-temp/email-header.php';

if (is_admin()) {
    // customizing tinymce
    include 'customize-tinymce.php';
    // for debuging use:
    // wp_remote_get('http://vmoh.ir/tbots/phptelegrambottest/phptelegrambottest/webhook.php');
}

// load language files
function my_plugin_init()
{
    load_plugin_textdomain('etuts-specific-plugin', false, 'etuts-specific-plugin/languages');
}
add_action('init', 'my_plugin_init');
