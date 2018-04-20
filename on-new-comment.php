<?php

add_action('wp_insert_comment', 'notify_author_and_admin_with_tbot_new_comment', 20, 2);
add_action('wp_insert_comment', 'notify_replied_comments_with_email', 20, 2);

function notify_author_and_admin_with_tbot_new_comment($commentID, $comment)
{
    global $telegram_bot;
    $send_notify_comment_bot = $telegram_bot . 'send-notify-comment.php';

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

    // data for the parent comment
    $parent_comment_info = null;
    if ($parent_comment) {
        $parent_comment = get_comment($comment->comment_parent);
        $parent_comment_info = [
            'comment_content' => $parent_comment->comment_content,
            'comment_author' => $parent_comment->comment_author,
        ];
    }
    
    // data for the comment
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

    // sending notification to administrator
    $super_admins = get_users(['role' => 'administrator']);
    foreach ($super_admins as $i => $admin) {
        $super_admins[$i]        = $admin        = $admin->user_login;
        $data['author_username'] = $admin;
        wp_remote_post($send_notify_comment_bot, ['body' => $data]);
    }

    // sending notification to the author
    if ($send_to_author && !in_array($author->user_login, $super_admins)) {
        $data['author_username'] = $author->user_login;
        wp_remote_post($send_notify_comment_bot, ['body' => $data]);
    }

}
function notify_replied_comments_with_email($commentID, $comment)
{
    // debug_vmoh_test('vahdi3');
    if (get_comment($commentID) != $comment) {
        return;
    }
    $post_id = $comment->comment_post_ID;
    $post = get_post( $post_id );
    $post_title = $post->post_title;
    $comment_content = $comment->comment_content;
    $comment_link = get_comment_link( $comment );
    $parent = get_comment($comment->comment_parent);
    $author = ($parent->comment_author == '') ? __('unknown','etuts-specific-plugin') : $parent->comment_author;
    $email = $parent->comment_author_email;

    $email_subject = "etuts.ir - یک کامنت در پاسخ به کامنت شما";

    // message content
    $header = email_template_header($email_subject);
    $footer = email_template_footer();
    

    $message =  $header .
                '<h3>در مطلب «'.$post_title.'» به این دیدگاه شما پاسخ داده شده.</h3>' .
                '<h4>دیدگاه شما:</h4>'.
                '<p style="padding: 20px; background: #eee">' . $comment_content . '</p>'.
                '<p>این پاسخ را از طرف «'. $author .'» دریافت می کنید. برای مشاهده ی کامنت، روی لینک زیر کلیک کنید:</p>' .
                '<p style="text-align:center"><a href="'. $comment_link .'">مشاهده</a></p>' .
                $footer;

    wp_mail($email, $email_subject, $message);
}
