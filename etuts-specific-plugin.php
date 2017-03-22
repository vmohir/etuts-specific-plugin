<?php
/*
Plugin Name: Custom plugin for etuts.ir
Description: Etuts specific plugin
*/

// a widget for displaying latest posts with thumbnails
include('show-recent-posts-widget.php');
// setting the default display name for registered users
include('set-user-display-name.php');
// ajax popup login form
// include('ajax-popup-login-form.php');
// post views count
include('post-views-count.php');
// customizing woocommerce
include('customize-woocommerce.php');
// anonymous post to topic forum
include('anonymous-forum-post.php');
// change wordpress default email address
// include('change-wordpress-default-email-address.php');

if (is_admin()) {
	// customizing tinymce
	include('customize-tinymce.php');
}

?>