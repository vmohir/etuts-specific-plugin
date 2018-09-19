<?php
// bbpress action
//add_action('bbp_new_topic', 'send_new_reply_topic_to_bot', 10, 1);

function send_new_reply_topic_to_bot($topic_id)
{
	$topic_title   = strip_tags( bbp_get_topic_title( $topic_id ) );
	$bbp_topic_content = bbp_get_topic_content( $topic_id );
	$topic_url = bbp_get_topic_author_display_name( $topic_id );
//    $topic_data = [
//        'title' => $title,
//        'content' => $content,
//        // 'author' => $author
//    ];
//    // data to send to bot
//    $data = [
//        'is_topic' => $is_topic,
//        'topic' => $topic_data,
//        'reply' => $reply_data,
//    ];

//    // sending notification to administrator
//    $super_admins = get_users(['role' => 'administrator']);
//    foreach ($super_admins as $i => $admin) {
//        $super_admins[$i] = $admin = $admin->user_login;
//        $data['etuts_username'] = $admin;
//        wp_remote_post($send_notify_comment_bot, ['body' => $data]);
//    }
}
