<?php 

add_action( 'wp_insert_comment', 'notify_author_admin_with_tbot', 20, 2 );

function notify_author_admin_with_tbot($commentID , $comment) {
	$send_notify_comment_bot = 'https://vmoh.ir/tbots/phptelegrambottest/phptelegrambottest/send-notify-comment.php';

	if (get_comment($commentID) != $comment) return;

	$post = get_post( $comment->comment_post_ID );
	$author = get_userdata( $post->post_author );

	// if comment author == post author
	if ($author->user_email == $comment->comment_email) return;

	$just_notif = ($comment->comment_approved == 1 || $comment->comment_approved == 'spam') ? true : false;

	$data = [
		'author_username' => $author->user_login,
		'post_title' => $post->post_title,
		'post_link' => get_post_permalink($post->ID),
		'comment_content' => $comment->comment_content,
		'comment_author' => $comment->comment_author,
		'comment_date' => $comment->comment_date,
		'comment_id' => $commentID,
		'just_notif' => $just_notif,
	];

	wp_remote_post( $send_notify_comment_bot, ['body' => $data] );



	$super_admins = get_super_admins();
	foreach ($super_admins as $admin) {
		$data['author_username'] = $admin;
		$data['comment_date'] .= ' ' . count($super_admins);
		wp_remote_post( $send_notify_comment_bot, ['body' => $data] );
	}

}