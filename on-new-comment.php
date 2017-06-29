<?php 

add_action( 'wp_insert_comment', 'notify_author_with_tbot', 20, 2 );

function notify_author_with_tbot($commentId , $comment) {
	$post = get_post( $comment->comment_post_ID );
	$author = get_userdata( $post->post_author );

	$data['author_username'] = $author->user_login;
	$data['post_title'] = $post->post_title;
	$data['post_link'] = get_post_permalink($post->ID);
	$data['comment_content'] = $comment->comment_content;
	$data['comment_author'] = $comment->comment_author;
	$data['comemnt_date'] = $comment->comment_date;
	$data['comment_id'] = $commentId;

	wp_remote_post( 'https://vmoh.ir/tbots/phptelegrambottest/phptelegrambottest/send-notify-comment.php', ['body' => $data] );
}