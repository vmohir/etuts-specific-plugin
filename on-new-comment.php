<?php 

add_action( 'wp_insert_comment', 'notify_author_admin_with_tbot', 20, 2 );

function notify_author_admin_with_tbot($commentID , $comment) {
	$send_notify_comment_bot = 'https://vmoh.ir/tbots/phptelegrambottest/phptelegrambottest/send-notify-comment.php';

	if (get_comment($commentID) != $comment) return;

	$post = get_post( $comment->comment_post_ID );
	$author = get_userdata( $post->post_author );

	// if comment author == post author
	if ($author->user_email == $comment->comment_email) return;
	if ($comment->comment_approved == 'spam') return;

	$just_notif = ($comment->comment_approved == 1 ) ? true : false;

	$data = [
		'post_title' => $post->post_title,
		'post_link' => get_post_permalink($post->ID),
		'comment_content' => $comment->comment_content,
		'comment_author' => $comment->comment_author,
		'comment_date' => $comment->comment_date,
		'comment_id' => $commentID,
		'just_notif' => $just_notif,
	];


	$super_admins = get_users( ['role' => 'administrator']);
	foreach ($super_admins as $i => $admin) {
		$super_admins[$i] = $admin = $admin->user_login;
		$data['author_username'] = $admin;
		wp_remote_post( $send_notify_comment_bot, ['body' => $data] );
	}


	if (!in_array($author->user_login, $super_admins)) {
		$data['author_username'] = $author->user_login;
		wp_remote_post( $send_notify_comment_bot, ['body' => $data] );
	}

}