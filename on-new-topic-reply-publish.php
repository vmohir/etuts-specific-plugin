<?php
// bbpress action

function send_new_reply_topic_to_bot()
{
    $topic_data = [
        'title' => $title,
        'content' => $content,
        // 'author' => $author
    ];
    // data to send to bot
    $data = [
        'is_topic' => $is_topic,
        'topic' => $topic_data,
        'reply' => $reply_data,
    ];

    // sending notification to administrator
    $super_admins = get_users(['role' => 'administrator']);
    foreach ($super_admins as $i => $admin) {
        $super_admins[$i] = $admin = $admin->user_login;
        $data['etuts_username'] = $admin;
        wp_remote_post($send_notify_comment_bot, ['body' => $data]);
    }
}
