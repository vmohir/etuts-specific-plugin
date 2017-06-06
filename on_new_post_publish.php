<?php 
// add_action(  'pending_to_publish',  'on_new_post_published', 20, 1 );
// add_action(  'draft_to_publish',  'on_new_post_published', 20, 1 );
add_action(  'future_to_publish',  'on_scheduled_post_published', 20, 1 );
// add_action(  'publish_to_publish',  'on_scheduled_post_published', 20, 1 );
// add_action( 'transition_post_status', 'on_new_post_published', 20, 3 );
// add_action(  'draft_to_draft',  'on_new_post_published', 20, 1 ); // debug
/*add_action( 'wp_insert_post', 'on_new_post_inserted', 20, 3 );

function on_new_post_inserted( $post_id, $post, $update ) {
	if ($post->post_status != 'publish' || $update)
		return;
	on_new_post_published($post->post_status, 'draft' , $post);
}*/
function on_scheduled_post_published($post) {
	on_new_post_published('publish', 'future', $post);
}
function on_new_post_published( $new_status, $old_status, $post) {
	if ($new_status != 'publish' || $old_status != 'future')
		return;
	$id = $post->ID;
	$format = get_post_format($post) ? : 'standard';
	$title = $post->post_title;

	$content = ($post->post_content);
	$content = str_replace('<!--more-->', '', $content);
	$excerpt = get_excerpt_by_id($id);

	$image_link = get_the_post_thumbnail_url($post, 'full');
	$post_link = get_post_permalink($id);

	$parent_category = false;
	foreach((get_the_category($id)) as $category) {
		if ($category->category_parent == 0) {
			$parent_category = $category->name;
		}
	}
	
	if ($format == 'aside') { // send post to telegram channel
		$bot_id = get_post_meta( $id, 'bot_id', true );
		$data = [
			'title' => $title,
			'content' => $content,
			'bot_id' => $bot_id,
			'image_link' => $image_link,
			// 'debug' => $old_status . ' ' . $new_status,
		];
		wp_remote_post('https://vmoh.ir/tbots/phptelegrambottest/phptelegrambottest/send-post.php', ['body' => $data]);
	} else if ($format == 'standard') {
		if ($parent_category == false)
			return;
		$data = [
			'title' => $title,
			'excerpt' => $excerpt,
			'image_link' => $image_link,
			'category' => $parent_category,
			'post_link' => $post_link,
		];
		wp_remote_post('https://vmoh.ir/tbots/phptelegrambottest/phptelegrambottest/send-last-rss.php', ['body' => $data]);
	}
}

function get_excerpt_by_id($post_id){
    $the_post = get_post($post_id); //Gets post ID
    $the_excerpt = $the_post->post_content; //Gets post_content to be used as a basis for the excerpt
    $excerpt_length = 35; //Sets excerpt length by word count
    $the_excerpt = strip_tags(strip_shortcodes($the_excerpt)); //Strips tags and images
    $words = explode(' ', $the_excerpt, $excerpt_length + 1);

    if(count($words) > $excerpt_length) :
        array_pop($words);
        array_push($words, '…');
        $the_excerpt = implode(' ', $words);
    endif;

    $the_excerpt = '<p>' . $the_excerpt . '</p>';
    $the_excerpt = str_replace("\n\n\n\n", " ", $the_excerpt);
    $the_excerpt = str_replace("\n\n\n", " ", $the_excerpt);
    $the_excerpt = str_replace("\n\n", " ", $the_excerpt);
    $the_excerpt = str_replace("\n", " ", $the_excerpt);
    return $the_excerpt;
}
