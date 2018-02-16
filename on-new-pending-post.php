<?php
// add_action(  'pending_to_publish',  'notify_admins_with_tbot_new_pending_post', 20, 1 );
// add_action(  'draft_to_publish',  'notify_admins_with_tbot_new_pending_post', 20, 1 );
add_action('transition_post_status', 'notify_admins_with_tbot_new_pending_post', 20, 3);
// add_action(  'draft_to_draft',  'notify_admins_with_tbot_new_pending_post', 20, 1 ); // debug

function notify_admins_with_tbot_new_pending_post($new_status, $old_status, $post)
{
    global $telegram_bot;
    if ($new_status != 'pending' || $old_status == 'pending') {
        return;
    }

    $id = $post->ID;
    $format = get_post_format($post) ?: 'standard';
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
    send_email_to_admin($title, var_export($data, true));
    wp_remote_post($telegram_bot . 'send-pending-post.php', ['body' => $data]);
}
