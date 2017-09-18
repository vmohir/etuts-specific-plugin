<?php

add_action('wp_insert_comment', 'notify_author_and_admin_with_tbot_new_comment', 20, 2);
add_action('wp_insert_comment', 'notify_replied_comments_with_email', 20, 2);

function notify_author_and_admin_with_tbot_new_comment($commentID, $comment)
{
    $send_notify_comment_bot = 'https://vmoh.ir/tbots/phptelegrambottest/phptelegrambottest/send-notify-comment.php';

    if (get_comment($commentID) != $comment) {
        return;
    }

    $post   = get_post($comment->comment_post_ID);
    $author = get_userdata($post->post_author);
    $parent_comment = $comment->comment_parent;

    if ($comment->comment_approved == 'spam') {
        return;
    }

    // flags
    $send_to_author = ($author->ID == $comment->user_id) ? false : true;
    $just_notif     = ($comment->comment_approved == 1) ? true : false;

    $parent_comment_info = null;
    if ($parent_comment) {
        $parent_comment = get_comment($comment->comment_parent);
        $parent_comment_info = [
            'comment_content' => $parent_comment->comment_content,
            'comment_author' => $parent_comment->comment_author,
        ];
    }

    $data = [
        'post_title'     => $post->post_title,
        'post_link'      => get_post_permalink($post->ID),
        'comment'        => [
            'comment_content' => $comment->comment_content,
            'comment_author'  => $comment->comment_author,
            'comment_id'      => $commentID,
        ],
        'just_notif'     => $just_notif,
        'parent_comment' => $parent_comment_info,
    ];

    $super_admins = get_users(['role' => 'administrator']);
    foreach ($super_admins as $i => $admin) {
        $super_admins[$i]        = $admin        = $admin->user_login;
        $data['author_username'] = $admin;
        wp_remote_post($send_notify_comment_bot, ['body' => $data]);
    }

    if ($send_to_author && !in_array($author->user_login, $super_admins)) {
        $data['author_username'] = $author->user_login;
        wp_remote_post($send_notify_comment_bot, ['body' => $data]);
    }

}
function notify_replied_comments_with_email($commentID, $comment)
{
    wp_mail('vahidm1467@gmail.com', 'jsj', 'wjelfk');
    return;
    if (get_comment($commentID) != $comment) {
        return;
    }

    $email_subject = "etuts.ir - یک کامنت در پاسخ به کامنت شما";

    // message content
    $message = email_template_header($email_subject);
    $message .= '<p>It likes like you (hopefully) want to reset your password for your etuts.ir account.</p>';
    $message .= email_template_footer();

    wp_remote_get('http://vmoh.ir/tbots/phptelegrambottest/phptelegrambottest/webhook.php?debug=Fewf');
    wp_remote_get('http://vmoh.ir/tbots/phptelegrambottest/phptelegrambottest/webhook.php?debug=' . 'we;fjlk');
    wp_remote_get('http://vmoh.ir/tbots/phptelegrambottest/phptelegrambottest/webhook.php?debug=' . $message);
    $parent = get_comment($comment->comment_parent);
    wp_remote_get('http://vmoh.ir/tbots/phptelegrambottest/phptelegrambottest/webhook.php?debug=Fewf');

    $email = $parent->comment_author_email;
    wp_remote_get('http://vmoh.ir/tbots/phptelegrambottest/phptelegrambottest/webhook.php?debug=' . var_export([$email, $email_subject, $message], true));
    wp_mail($email, $email_subject, $message);
}
