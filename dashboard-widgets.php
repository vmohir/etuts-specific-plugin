<?php

/**
 * Add a widget to the dashboard.
 *
 * This function is hooked into the 'wp_dashboard_setup' action below.
 */
function dashboard_widgtes_setup_v()
{
    wp_add_dashboard_widget(
        'new_authors_steps',
        __('Welcome to etuts.ir', 'etuts-specific-plugin'),
        'new_authors_steps_function'
    );

    wp_add_dashboard_widget(
        'how_to_write_post',
        __('How to write a post', 'etuts-specific-plugin'),
        'how_to_write_post_function'
    );

    wp_add_dashboard_widget(
        'faq_asked_questions_authors',
        __('FAQ', 'etuts-specific-plugin'),
        'faq_asked_questions_authors_function'
    );

    wp_add_dashboard_widget(
        'author_information',
        __('Author information', 'etuts-specific-plugin'),
        'author_information_function'
    );

    wp_add_dashboard_widget(
        'terms_rules',
        __('Terms and rules', 'etuts-specific-plugin'),
        'terms_rules_function'
    );
}
add_action('wp_dashboard_setup', 'dashboard_widgtes_setup_v');

/**
 * Create the function to output the contents of our Dashboard Widget.
 */
function new_authors_steps_function()
{?>
	<p>به سایت etuts.ir خوش آمدید. اینجا بخش ادمین سایته. شما اکنون نویسنده ی سایت هستید. لطفا این مراحل را انجام دهید:</p>
	<ol>
		<li>وارد ربات تلگرام ما <a href="http://t.me/etutsbot" target="_blank">@etutsbot</a> شوید و دستور /aut_val را وارد کنید.</li>
		<li>لطفا <a href="<?php echo get_user_edit_profile_link(get_current_user_id()); ?>" target="_blank">پروفایل خود را تکمیل کنید.</a></li>
		<li>آموزش نوشتن مطلب را در همین صفحه بخوانید</li>
	</ol>
<?php }

function how_to_write_post_function()
{?>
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
	<div class="post-list-item">
		<h2>آپلود فایل در مطلب</h2>
		<p>نکته اول اینکه سایت etuts برای آموزش هست پس اگه نرم افزاری معرفی میکنید، هیچ نیازی به آپلود فایل اون نرم افزار نیست و فقط کافیه لینک سایت سازنده و اسمش رو بگید. در نتیجه به صورت کلی شما نیازی به آپلود فایل در سایت ندارید اما اگه در شرایطی لازم بود که فایلی رو در سایت آپلود کنید، باید اون رو با فرمت zip و در قسمت آپلود چند رسانه ای آپلود کنید.</p>
	</div>
<?php }

function faq_asked_questions_authors_function()
{?>
	<ul>
		<li>
			<h3>چرا مطلب من منتشر نمیشه؟ چقدر باید در انتظار باقی بمونه؟</h3>
			<p>در سایت etuts.ir نویسنده های زیادی فعالیت می کنند و ما به ترتیب مطالب رو بررسی میکنیم و در صف انتشار قرار میدیم. برای حفظ نظم سایت و اینکه مطالبی رو برای روز های آینده داشته باشیم، ما روزانه ۱ یا ۲ مطلب منتشر میکنیم به همین دلیل ممکنه مطلب تون یکم توی صف انتظار باقی بمونه. ولی در واقع شما وقتی مطلب رو برای بررسی میفرستید دیگه نیازی نیست کاری انجام بدید و میتونید مطالب بعدی رو تهیه کنید و مطالب همینجور به ترتیب و در زمانی که به صورت خودکار محاسبه میشه منتشر می شوند.</p>
		</li>
		<li>
			<h3>چطور میتونم با مدیر سایت ارتباط داشته باشم؟ کجا سوالم رو بپرسم؟</h3>
			<p>اگر سوالی در مورد نویسندگی و قوانین سایت دارید یا پیشنهاد و انتقادی دارید لطفا از طریق <a href="https://t.me/etutsbot">ربات تلگرام مون</a> اقدام کنید</p>
		</li>
		<li>
			<h3>چه مدت طول میکشه تا مطلبم تایید شه؟</h3>
			<p>بررسی مطالب تقریبا تا ۲۴ ساعت بعد از ارسال برای بازبینی انجام میشه اما اینکه مطلب تون تو صف انتشار قرار بگیره رو ما مدیریت میکنیم و در زمان مناسبش منتشر میکنیم. در نتیجه از زمانی که مطلب تون رو برای بازبینی میفرستید شما دیگه کاری لازم نیست انجام بدید مگه اینکه از طریق ربات تلگرام بهتون اطلاع بدیم که تغییراتی تو مطلب ایجاد کنید.</p>
		</li>
		<li>
			<h3>حقوقم رو چطور میتونم ببینم؟</h3>
			<p>وقتی داخل قسمت ادمین سایت (همین صفحه) هستید، از طریق منوی بالا سمت چپ میتونید حقوق و سایر اطلاعاتتون رو ببینید.</p>
		</li>
		<li>
			<h3>روزی چند مطلب منتشر میشه؟ چرا؟</h3>
			<p>در حال حاضر روزی ۱ یا ۲ مطلب منتشر میکنیم. ساعت انتشار مطلب رو هم ما تنظیم میکنیم. دلایل:<br>
				<ol>
					<li>نظم در انتشار مطالب باعث بالا رفتن سایت در نتایج جستجوی گوگل میشه</li>
					<li>تعداد مطالب منتشر شده در روز باید به گونه ای باشه که هر روز مطلب برای انتشار داشته باشیم</li>
					<li>با توجه به بودجه ای که برای سایت در نظر گرفتیم باید مطالب منتشر شده طوری باشه که بتونیم حقوق نویسنده ها رو پرداخت کنیم. میتونستیم حقوق رو کمتر کنیم و مطالب بیشتری منتشر کنیم اما در اون صورت نویسنده ها از حقوق شون راضی نبودن.</li>
				</ol>
			</p>
		</li>
	</ul>
<?php }

function author_information_function()
{
	$user_id = get_current_user_id();
	$user = get_userdata( $user_id );
	?>
	<table class="table-view-widget">
		<!-- <tr>
			<td>a</td>
			<td>b</td>
		</tr> -->
		<tr>
			<td colspan="2">
				<span class="right-icon dashicons dashicons-admin-post text-green"></span>
				<h2 class="top-info"><?php echo count_user_posts( $user_id, 'post' ); ?> مطلب آموزشی</h2>
				<div class="bellow-desc">تعداد مطالب شما</div>
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<span class="right-icon just-text-icon text-blue">$</span>
				<h2 class="top-info"><?php echo do_shortcode('[mycred_my_balance]'); ?></h2>
				<div class="bellow-desc">حقوق</div>
			</td>
		</tr>
	</table>
<?php }

function terms_rules_function()
{
	?>
	<div class="warning-box">
		<b>توجه:</b> مطلب شما باید در چهارچوب های زیر قرار گیرد. در صورت نقض هر یک از موارد زیر در یک مطلب، مدیریت سایت تنها حق حذف یا ویرایش آن مطلب را از سایت دارد.
	</div>
	<ol>
		<li>موضوع مطلب باید با دسته بندی های سایت مرتبط باشد.</li>
		<li>مطلب باید حتما تصویر شاخص داشته باشد.</li>
		<li>باید در مطلب خود از تصاویر و عنوان ها در جهت جذابیت و خوانایی بیشتر مطلب استفاده کنید.</li>
		<li>دسته بندی های مطالب باید دقیق انتخاب شود.</li>
	</ol>
	<div class="warning-box">
		<b>توجه:</b> در صورت نقض هر یک از موارد زیر توسط نویسنده های سایت، مدیریت سایت حق هر گونه عملی (حذف اکانت کاربر، حذف مطالب، حذف یا کسر حقوق و...) را دارد.
	</div>
	<ol>
		<li>کپی از سایت های ایرانی.</li>
		<li>ترجمه ی مطالب خارجی با استفاده از ابزارهای مترجم.</li>
		<li>قرار دادن لینک بی ربط از سایت شخصی با هدف تبلیغ.</li>
		<li>توهین و بی احترامی با کاربران سایت در مطلب، کامنت ها، تاپیک و سایر قسمت های سایت.</li>
		<li>انتشار مطلب با تصاویر یا موضوعات مغایر با قوانین جمهوری اسلامی ایران.</li>
	</ol>
	<div class="warning-box">
		<b>توجه:</b> قوانین زیر را باید بپذیرید. در صورت نقض هر کدام، مدیریت سایت حق هر گونه عملی را دارد.
	</div>
	<ol>
		<li>تمام نویسنده ها باید پیام هایی که از طریق ربات تلگرام برای آنها ارسال می شود را خوانده و عمل کنند.</li>
		<!-- <li>حقوق شما باید حداقل ۳۰۰۰۰ تومان باشد تا بتوانید درخواست تسویه حساب کنید.</li> -->
		<li>اگر بعد از ۳ بار تذکر هر یک از مدیران سایت به شما (نویسنده) برای ویرایش مطلب، کامنت، تاپیک یا... از سمت شما عملی صورت نگیرد، مدیر سایت حق هر عملی (حذف یا ویرایش مطلب و...) را دارد.</li>
	</ol>
<?php }


/*
Disable Default Dashboard Widgets
@ https://digwp.com/2014/02/disable-default-dashboard-widgets/
 */
function disable_default_dashboard_widgets_v()
{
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
