<?php
/*
Plugin Name: specific plugin for etuts.ir
Description: Etuts specific plugin
*/

// a widget for displaying latest posts with thumbnails
include('show-recent-posts-widget.php');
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
include('on_new_post_publish.php');
// publish to channel button
include('publish-to-channel.php');

if (is_admin()) {
	// customizing tinymce
	include('customize-tinymce.php');
}

// for testing
include('add-bbpress-quick-topic-comment-form.php');

function my_plugin_init() {
  load_plugin_textdomain( 'etuts-specific-plugin', false, 'etuts-specific-plugin/languages' );
}
add_action('init', 'my_plugin_init');
function debug_load_textdomain( $domain , $mofile  ){
	// if (current_user_can( 'administrator' ))
    	// echo "Trying ",$domain," at ",$mofile,"<br />\n";
}
add_action('load_textdomain','debug_load_textdomain',10,2);
?>
