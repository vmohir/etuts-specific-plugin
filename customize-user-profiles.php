<?php
/*============================================
 * Add social media links to wordpress author profile
 * ===========================================*/
function new_social_media_links($contactmethods)
{
    $contactmethods['google_plus'] = 'Google plus username';
    $contactmethods['instagram'] = 'Instagram id';
    $contactmethods['telegram_id'] = 'Telegram id';
    $contactmethods['twitter'] = 'Twitter username';
    $contactmethods['linkedin'] = 'Linkedin username';

    return $contactmethods;
}
add_filter('user_contactmethods', 'new_social_media_links', 10, 1);
