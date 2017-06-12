<?php 
add_action( 'comment_form_before', 'add_bbpress_quick_topic_comment_form_before');
function add_bbpress_quick_topic_comment_form_before() {
	if (current_user_can('administrator')) {
		?>
		<div id="respond-topic-tabs">
		<p>test</p>
		<?php
	}
}
add_action( 'comment_form_after', 'add_bbpress_quick_topic_comment_form_after');
function add_bbpress_quick_topic_comment_form_after() {
	if (current_user_can('administrator')) {
		?>
		</div>
		<?php
	}
}