<?php

// Authorship Signup form -------------------------------------------------------------------------- >
function authorship_signup_form_shortcode($atts)
{
    extract(shortcode_atts(array(
        'show_text' => "true",
    ), $atts));

    $show_text = ($show_text === "true") ? true : false;

    $output = ($show_text) ? '<div class="post-list-item inside-block">' : '<div>';
    if (!is_user_logged_in() && $show_text) {
        $output .= '<p>' . __('you must be logged in. Please login/signup first', 'etuts-specific-plugin') . '</p>';
    } else {
        $curr_user = wp_get_current_user();
        $username_value = $curr_user->user_login;

        if (!user_can($curr_user, 'edit_posts')) {
            $output .= '
			<form method="post" action="' . plugin_dir_url(__FILE__) . 'scripts/signup-user-as-author.php">
				<input type="hidden" name="username" value="' . $username_value . '" />';
            if ($show_text) {
                $output .= '<p>' . __('To signup as an author, Press the following button', 'etuts-specific-plugin') . '</p>';
            }
            $output .= '<input name="submit" type="submit" value="' . __('Sign me up as author', 'etuts-specific-plugin') . '" />
			</form>';
        } else {
            $output .= __('You\'re already an author', 'etuts-specific-plugin');
        }
    }

    $output .= '</div>';
    // Return output
    return $output;

}
add_shortcode('authorship_signup_form', 'authorship_signup_form_shortcode');
