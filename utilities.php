<?php
$telegram_bot = 'https://vmoh.ir/tbots/etuts231270951:AAG9oaE_vL9cKr-yf-Qmqvtl2uHSOuBaVzM/etuts-telegram-bot/';
function send_email_to_admin($subject, $message)
{
    wp_mail('email@etuts.ir', $subject, $message);
}
function my_console_log($data)
{
    echo '<script>';
    echo 'console.log(' . json_encode($data) . ')';
    echo '</script>';
}
function debug_vmoh_test($data)
{
    file_get_contents('http://vmoh.ir/tbots/vmohtest503492933:AAG2KS4oWKEL-dKfgxJKHCN37pfTMkufI04/vmoh-test-tbot/debug.php?' . http_build_query([$data]));
}
