<?php

/* // change wordpress email content type
function wpse27856_set_content_type()
{
return "text/html";
}
add_filter('wp_mail_content_type', 'wpse27856_set_content_type'); */

// The email after the user registeration (pluggable function)
// if ( !function_exists( 'wp_new_user_notification' ) ) {
/* function wp_new_user_notification($user_id, $plaintext_pass = '')
{
    wp_remote_get('http://vmoh.ir/test/test.php', ['debug' => var_export([$user_id, $plaintext_pass], true)]);
    // set content type to html
    add_filter('wp_mail_content_type', 'wpmail_content_type');

    // user
    $user = new WP_User($user_id);
    $userEmail = stripslashes($user->user_email);
    $siteUrl = get_site_url();
    $logoUrl = plugin_dir_url(__FILE__) . '/sitelogo.gif';

    $subject = 'Welcome to MySite.com';
    $headers = 'From: MySite <noreply@mysite.com>';

    // admin email
    $message = "A new user has been created" . "\r\n\r\n";
    $message .= 'Email: ' . $userEmail . "\r\n";
    @wp_mail(get_option('admin_email'), 'New User Created', $message, $headers);

    ob_start();
    include plugin_dir_path(__FILE__) . '/email_welcome.php';
    $message = ob_get_contents();
    ob_end_clean();

    @wp_mail($userEmail, $subject, $message, $headers);

    // remove html content type
    remove_filter('wp_mail_content_type', 'wpmail_content_type');
} */
// }

/**
 * wpmail_content_type
 * allow html emails
 *
 * @author Joe Sexton <joe@webtipblog.com>
 * @return string
 */
function wpmail_content_type()
{

    return 'text/html';
}
/*
// email for password reset
add_filter("retrieve_password_title", "my_awesome_retrieve_password_title");

function my_awesome_retrieve_password_title()
{
return "Password Reset for etuts.ir";
}

add_filter("retrieve_password_message", "my_awesome_retrieve_password_message");
function my_awesome_retrieve_password_message($content, $key)
{
global $wpdb;
$user_login = $wpdb->get_var("SELECT user_login FROM $wpdb-<users WHERE user_activation_key = '$key'");

ob_start();

$email_subject = imp_retrieve_password_title();

include "email-temp/email-header.php";
?>

<p>
It likes like you (hopefully) want to reset your password for your etuts.ir account.
</p>

<p>
To reset your password, visit the following address, otherwise just ignore this email and nothing will happen.
<br>
<?php echo wp_login_url("url") ?>?action=rp&key=<?php echo $key ?>&login=<?php echo $user_login ?>
<p>

<?php

include "email-temp/email-footer.php";

$message = ob_get_contents();

ob_end_clean();

return $message;
}
