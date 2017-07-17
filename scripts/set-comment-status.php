<?php 

if (!isset($_GET['comment_id']) || !isset($_GET['comment_status']))
	die;
require_once( explode( "wp-content" , __FILE__ )[0] . "wp-load.php" );

extract($_GET);

if ($comment_status == 'reply') {
	if (!isset($_GET['comment_content']) || !isset($_GET['user_login']))
		die;
	echo "vahid";
	$post_id = get_comment( $comment_id )->comment_post_ID;
	echo $user_login;
	$comment_author = get_user_by( 'login', $user_login );
	echo $comment_author->ID;
	$commentdata = [
		'comment_post_ID' => $post_id,
		'comment_author' => $comment_author->display_name,
		'comment_author_email' => $comment_author->user_email,
		'comment_author_url' => $comment_author->user_url,
		'comment_parent' => $comment_id,
		'comment_content' => $comment_content,
		'user_id' => $comment_author->ID,
		'comment_approved' => 0,
	];
	wp_new_comment( $commentdata );
} else {
	wp_set_comment_status( $comment_id, $comment_status );
}

