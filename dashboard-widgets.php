<?php 

/**
 * Add a widget to the dashboard.
 *
 * This function is hooked into the 'wp_dashboard_setup' action below.
 */
function dashboard_widgtes_setup_v() {
	wp_add_dashboard_widget(
		'new_authors_steps',
		__( 'Welcome to etuts.ir', 'etuts-specific-plugin' ),
		'new_authors_steps_functions'
	);

	wp_add_dashboard_widget(
		'how_to_write_post',
		__( 'How to write a post', 'etuts-specific-plugin' ),
		'how_to_write_post_functions'
	);
}
add_action( 'wp_dashboard_setup', 'dashboard_widgtes_setup_v' );

/**
 * Create the function to output the contents of our Dashboard Widget.
 */
function new_authors_steps_functions() { ?>
	<p>به سایت etuts.ir خوش آمدید. اینجا بخش ادمین سایته. شما اکنون نویسنده ی سایت هستید. لطفا این مراحل را انجام دهید:</p>
	<ol>
		<li>وارد ربات تلگرام ما <a href="http://t.me/etutsbot" target="_blank">@etutsbot</a> شوید و دستور /aut_val را وارد کنید.</li>
		<li>لطفا <a href="<?php echo get_user_edit_profile_link(get_current_user_id()); ?>" target="_blank">پروفایل خود را تکمیل کنید.</a></li>
		<li>آموزش نوشتن مطلب را در همین صفحه بخوانید</li>
	</ol>
<?php }

function how_to_write_post_functions() { ?>
	<p>بزودی...</p>
<?php }



/*
	Disable Default Dashboard Widgets
	@ https://digwp.com/2014/02/disable-default-dashboard-widgets/
*/
function disable_default_dashboard_widgets_v() {
	global $wp_meta_boxes;
	// wp..
	unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_activity']); // fa'aliat
	unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_right_now']); // dar yek negah
	// unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_recent_comments']);
	unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_incoming_links']);
	unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_plugins']);
	unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_primary']); // akhbar va rooydad haye wordpress
	// unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_secondary']);
	unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_quick_press']); // pish nevis sari'
	// unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_recent_drafts']);
	// bbpress
	unset($wp_meta_boxes['dashboard']['normal']['core']['bbp-dashboard-right-now']);
}
add_action('wp_dashboard_setup', 'disable_default_dashboard_widgets_v', 999);
