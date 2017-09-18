<?php

// change wordpress email address
function change_wp_mail_from_v($email)
{
    return "noreply@etuts.ir";
}
add_filter("wp_mail_from", "change_wp_mail_from_v");

// change wordpress email from name
function change_wp_mail_from_name_v($from_name)
{
    return "etuts.ir - دنیای آموزش های تکنولوژی";
}
add_filter("wp_mail_from_name", "change_wp_mail_from_name_v");

// change wordpress email content type
function change_wp_mail_content_type()
{
    return "text/html";
}
add_filter("wp_mail_content_type", "change_wp_mail_content_type");

// The email after the user registeration (pluggable function)
function wp_new_user_notification($user_id, $plaintext_pass)
{
    $user = new WP_User($user_id);

    $user_login = stripslashes($user->user_login);
    $user_email = stripslashes($user->user_email);

    $email_subject = "Welcome to etuts.ir!";

    ob_start();

    include "email-temp/email-header.php";

    ?>

	<p>A very special welcome to you, <?php echo $user_login ?>. Thank you for joining etuts.ir!</p>

	<p>
		Your password is <strong style="color:orange"><?php echo $plaintext_pass ?></strong> <br>
		Please keep it secret and keep it safe!
	</p>

	<p>
		We hope you enjoy your stay at etuts.ir. If you have any problems, questions, opinions, praise,
		comments, suggestions, please feel free to contact us at any time
	</p>


	<?php
	include "email-temp/email-footer.php";

    $message = ob_get_contents();
    ob_end_clean();

    wp_mail($user_email, $email_subject, $message);
}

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

?>