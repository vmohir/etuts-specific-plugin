<?php

if (!isset($_GET['user_id'])) {
    die;
}
require_once( explode( "wp-content", __FILE__ )[0] . "wp-load.php" );

extract($_GET);

// zero the salary
if (function_exists('mycred_add') && function_exists('mycred_get_users_balance')) {
    $amount = mycred_get_users_balance($user_id);
    echo $amount;
    mycred_add('checkout_author', $user_id, (-1)*$amount, 'تسویه حساب حقوق');
}

// send notification to admin

// header('Location: ' . get_admin_url());
// exit();
