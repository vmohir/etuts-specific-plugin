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
		'new_authors_steps_function'
	);

	wp_add_dashboard_widget(
		'how_to_write_post',
		__( 'How to write a post', 'etuts-specific-plugin' ),
		'how_to_write_post_function'
	);

	wp_add_dashboard_widget(
		'faq_asked_questions_authors',
		__( 'FAQ', 'etuts-specific-plugin' ),
		'faq_asked_questions_authors_function'
	);
}
add_action( 'wp_dashboard_setup', 'dashboard_widgtes_setup_v' );

/**
 * Create the function to output the contents of our Dashboard Widget.
 */
function new_authors_steps_function() { ?>
	<p>به سایت etuts.ir خوش آمدید. اینجا بخش ادمین سایته. شما اکنون نویسنده ی سایت هستید. لطفا این مراحل را انجام دهید:</p>
	<ol>
		<li>وارد ربات تلگرام ما <a href="http://t.me/etutsbot" target="_blank">@etutsbot</a> شوید و دستور /aut_val را وارد کنید.</li>
		<li>لطفا <a href="<?php echo get_user_edit_profile_link(get_current_user_id()); ?>" target="_blank">پروفایل خود را تکمیل کنید.</a></li>
		<li>آموزش نوشتن مطلب را در همین صفحه بخوانید</li>
	</ol>
<?php }

function how_to_write_post_function() { ?>
	<div class="post-list-item">
		<h2>آموزش مبتدی مطلب نوشتن</h2>
		<p>در صورتی که با وردپرس آشنا نیستید، در <a href="http://etuts.ir/files/learn-authoring/">این لینک</a> می تونید آموزش نوشتن مطلب در وردپرس رو یاد بگیرین (کلا ۵ دقیقه وقت میگیره) این آموزش برای نسخه ی قبلی سایت etuts.ir آماده شده در نتیجه ممکنه بعضی چیزا تغییر کرده باشه.</p>
	</div>
	<h1>نکاتی که معمولا فراموش می شود:</h1>
	<div class="post-list-item">
		<h2>انتخاب به ترتیب دسته بندی ها</h2>
		<img src="<?php echo plugin_dir_url(__FILE__); ?>images/dashboard_widgets/choose-category.jpg">
		<p>وقتی دسته بندی مطلب رو انتخاب می کنید حتما دسته بندی مادر رو هم انتخب کنید.</p>
	</div>
	<div class="post-list-item">
		<h2>تصاویر را وسط چین کنید</h2>
		<img src="<?php echo plugin_dir_url(__FILE__); ?>images/dashboard_widgets/center-align-images.jpg">
		<p>لطفا تمام تصاویری که در مطلب خود قرار می دهید را وسط چین کنید.</p>
	</div>
<?php }

function faq_asked_questions_authors_function() { ?>
	<p>در حال تکمیل...</p>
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
