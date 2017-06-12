<?php 
// Etuts post view
function getPostViews($postID){
	$count_key = 'nonuniqueviews';
	$count = get_post_meta($postID, $count_key, true);
	if($count==''){
		delete_post_meta($postID, $count_key);
		add_post_meta($postID, $count_key, '0');
		return __('0 view','etuts-specific-plugin');
	}
	return $count . __(' views','etuts-specific-plugin');
}
function setPostViews($postID) {
	$user_ip = $_SERVER['REMOTE_ADDR']; //retrieve the current IP address of the visitor
	$key = $user_ip . 'x' . $postID; //combine post ID & IP to form unique key
	$value = array($user_ip, $postID); // store post ID & IP as separate values (see note)
	$visited = get_transient($key); //get transient and store in variable

	$count_key = 'nonuniqueviews';
	$count = get_post_meta($postID, $count_key, true);
	if($count==''){
		$count = 0;
		delete_post_meta($postID, $count_key);
		add_post_meta($postID, $count_key, '0');
	}else{
		$count++;
		update_post_meta($postID, $count_key, $count);
	}

	//check to see if the Post ID/IP ($key) address is currently stored as a transient
	if ( false === ( $visited ) ) {
		set_transient( $key, $value, 60*60*1 );

		// now run post views function
		$count_key = 'views';
		$count = get_post_meta($postID, $count_key, true);
		if($count==''){
			$count = 0;
			delete_post_meta($postID, $count_key);
			add_post_meta($postID, $count_key, '0');
		}else{
			$count++;
			do_action('unique_postview_increase');
			update_post_meta($postID, $count_key, $count);
		}
	}
}

?>