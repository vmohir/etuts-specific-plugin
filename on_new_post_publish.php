<?php 
// when new post (post_type = post) is published
add_action('publish_post', 'on_new_post_published', 30, 2);

function on_new_post_published($id , $post) {
	$format = $post->post_format;
	if ($format == 'aside') { // send post to telegram channel
		$title = $post->post_title;
		$content = $post->post_excerpt;
		$text = $title . "\n\n" . $content;
		$image_link = get_the_post_thumbnail_url($post, 'full');
		$data = [
			'text' => $text,
			'image_link' => $image_link,
		];
		wp_remote_post('http://vmoh.ir/tbots/phptelegrambottest/phptelegrambottest/send-post.php', ['body' => $data]);
	}
}
