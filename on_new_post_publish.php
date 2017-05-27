<?php 
// when new post (post_type = post) is published
add_action(  'pending_to_publish',  'on_new_post_published', 10, 2 );
add_action(  'draft_to_publish',  'on_new_post_published', 10, 2 );

function on_new_post_published( $ID, $post) {
	$format = get_post_format($post);
	if ($format == 'aside') { // send post to telegram channel
		$title = $post->post_title;
		$content = $post->post_content;
		$text = $title . "\n\n" . $content;
		$image_link = get_the_post_thumbnail_url($post, 'full');
		$data = [
			'text' => $text,
			'image_link' => $image_link,
		];
		wp_remote_post('https://vmoh.ir/tbots/phptelegrambottest/phptelegrambottest/send-post.php', ['body' => $data]);
	}
}
