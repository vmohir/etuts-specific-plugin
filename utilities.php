<?php
$telegram_bot = 'https://vmoh.ir/tbots/phptelegrambottest/phptelegrambottest/';
function send_email_to_admin($subject, $message)
{
    wp_mail('email@etuts.ir', $subject, $message);
}
