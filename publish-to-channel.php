<?php 

add_action( 'post_submitbox_start', function() {
	global $post;
	if (current_user_can( 'administrator' )) {
    	echo '<button class="button" href="'. plugin_dir_url( __FILE__ ) .'scripts/post-to-channel.php?post_id='. $post->ID .'">'.__( 'Send to channel', 'etuts-specific-plugin' ).'</button>';
    }
});

