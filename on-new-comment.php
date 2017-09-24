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
    if (get_comment($commentID) != $comment) {
        return;
    }
    $post_id = $comment->comment_post_ID;
    $comment_link = get_comment_link( $comment );
    $parent = get_comment($comment->comment_parent);
    $author = ($parent->comment_author == '') ? __('unknown','etuts-specific-plugin') : $parent->comment_author;
    $email = $parent->comment_author_email;

    $email_subject = "etuts.ir - یک کامنت در پاسخ به کامنت شما";

    // message content
    $header = email_template_header($email_subject);
    $footer = email_template_footer();
    

    $message =  $header .
                '<p>به دیدگاه شما در سایت etuts.ir پاسخ داده شده.</p>' .
                '<p>این پاسخ از طرف «'. $author .'» دریافت می کنید</p>' .
                '<p style="text-align:center"><a href="'. $comment_link .'">مشاهده ی کامنند</a></p>' .
                $footer;

    wp_mail($email, $email_subject, $message);
}
