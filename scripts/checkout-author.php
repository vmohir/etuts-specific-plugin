<?php

<<<<<<< HEAD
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
=======
if (!isset($_POST['user_id'])) {
    die('مشکلی در تسویه حساب پیش آمده لطفا به مدیر سایت اطلاع دهید.');
}
require_once( explode( "wp-content", __FILE__ )[0] . "wp-load.php" );

if (!(function_exists('mycred_add') && function_exists('mycred_get_users_balance'))) {
    die('مشکلی در تسویه حساب پیش آمده لطفا به مدیر سایت اطلاع دهید.');
}


extract($_POST);
if (count($bank_account) != 16)
    die('شماره کارت بانکی تان درست نیست.');
$user = get_userdata($user_id);

// zero the salary
$amount = mycred_get_users_balance($user_id);
if ($amount < 30000) {
    die('باید حداقل ۳۰۰۰۰ تومان حقوق داشته باشید تا بتوانید تسویه کنید.');
}
mycred_add('checkout_author', $user_id, (-1)*$amount, 'تسویه حساب حقوق');

// send notification to admin
update_user_meta($user_id, 'bank_account', $bank_account);

$data = [
    'etuts_user' => $user->user_login,
    'display_name' => $user->display_name,
    'bank_account' => $bank_account,
];
wp_remote_post('https://vmoh.ir/tbots/phptelegrambottest/phptelegrambottest/send-checkout.php', ['body' => $data]);

header('Location: ' . get_admin_url());
exit();
>>>>>>> f1ad1cd2e37cd576b0892f0b45f1c1325360b6f4
