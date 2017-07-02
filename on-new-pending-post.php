<?php 
// add_action(  'pending_to_publish',  'on_new_post_pending', 20, 1 );
// add_action(  'draft_to_publish',  'on_new_post_pending', 20, 1 );
add_action( 'transition_post_status', 'on_new_post_pending', 20, 3 );
// add_action(  'draft_to_draft',  'on_new_post_pending', 20, 1 ); // debug

function on_new_post_pending( $new_status, $old_status, $post) {
	if ($new_status != 'pending' || $old_status == 'pending')
		return;

	$id = $post->ID;
	$format = get_post_format($post) ? : 'standard';
	$title = $post->post_title;
	$post_link = get_post_permalink($id);

	$author = get_userdata($post->post_author);
	$author_name = $author->display_name;
	$author_username = $author->user_login;

	$data = [
		'title' => $title,
		'post_link' => $post_link,
		'author_name' => $author_name,
		'author_username' => $author_username,
	];

	wp_remote_post('https://vmoh.ir/tbots/phptelegrambottest/phptelegrambottest/send-pending-post.php', ['body' => $data]);
}
