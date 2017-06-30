<?php 

/*add_action( 'comment_post', 'show_message_function', 10, 2 );
function show_message_function( $commentID, $comment_approved ) {
	notify_author_with_tbot($commentID, get_comment( $commentID ));
}
*/add_action( 'wp_insert_comment', 'notify_author_with_tbot', 20, 2 );

function notify_author_with_tbot($commentID , $comment) {
	if (get_comment($commentID) != $comment)
		return;
	$post = get_post( $comment->comment_post_ID );
	$author = get_userdata( $post->post_author );

	$data = [
		'author_username' => $author->user_login,
		'post_title' => $post->post_title,
		'post_link' => get_post_permalink($post->ID),
		'comment_content' => $comment->comment_content,
		'comment_author' => $comment->comment_author,
		'comment_date' => $comment->comment_date,
		'comment_id' => $commentID,
	];

	wp_remote_post( 'https://vmoh.ir/tbots/phptelegrambottest/phptelegrambottest/send-notify-comment.php', ['body' => $data] );
}