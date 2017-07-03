<?php 

// Authorship Signup form -------------------------------------------------------------------------- >
function authorship_signup_form_shortcode( $atts ) {

	$output = '<div class="post-list-item inside-block">';
	if (!is_user_logged_in()) {
		$output .= '<p>' . __('you must be logged in. Please login/signup first', 'etuts-specific-plugin') . '</p>';
	} else {
		$curr_user = wp_get_current_user();
		$username_value = $curr_user->user_login;

		$output .= '
		<form method="post" action="'.plugin_dir_url( __FILE__ ).'scripts/signup-user-as-author.php">
			<input type="hidden" name="username" value="'. $username_value .'" />
			<p>'.__( 'To signup as an author, Press the following button', 'etuts-specific-plugin' ).'</p>
			<input name="submit" type="submit" value="'.__('Sign me up as author','etuts-specific-plugin').'" />
		</form>';
	}

	$output .= '</div>';
	// Return output
	return $output;

}
add_shortcode( 'authorship_signup_form', 'authorship_signup_form_shortcode' );

?>