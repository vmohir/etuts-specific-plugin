<?php
require_once explode("wp-content", __FILE__)[0] . "wp-load.php";

if (!isset($_POST['message_text']) || empty($_POST['message_text'])) {
    header('HTTP/1.1 500 Fill the form');
    header('Content-Type: application/json; charset=UTF-8');
    die(json_encode(array('message' => __('fill in the form', 'etuts-specific-plugin'))));
}
if (!empty($_POST['spamtrap']))  {
    header('HTTP/1.1 500 SPAM');
    header('Content-Type: application/json; charset=UTF-8');
    die(json_encode(array('message' => __('Hey don\'t spam', 'etuts-specific-plugin'))));
}

extract($_POST);

wp_mail(get_bloginfo('admin_email'), __('Quick report form message', 'etuts-specific-plugin'), $message_text);
