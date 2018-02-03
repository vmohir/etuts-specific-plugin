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
{
    $user_id   = get_current_user_id();
    $user      = get_userdata($user_id);
    $start_arg = http_build_query(['start' => 'aut' . '_' . $user->user_login . '_' . $user->user_email . '_' . $user->first_name . '_' . $user->last_name]);
    ?>
    <p>شما اکنون نویسنده ی سایت هستید. لطفا این مراحل را انجام دهید:</p>
    <ol>
        <li><b>ربات تلگرام:</b> <a href="http://t.me/etutsbot?<?php echo $start_arg ?>" target="_blank">روی این لینک کلیک کنید</a> تا به ربات وصل شوید</li>
        <li><b>تکمیل پروفایل:</b> <a href="<?php echo get_user_edit_profile_link(get_current_user_id()); ?>" target="_blank">پروفایل خود را تکمیل کنید</a></li>
    </ol>
<?php }

function how_to_write_post_function()
{
?>
    <div class="post-list-item">
        <h2>آموزش مبتدی مطلب نوشتن</h2>
        <p>در صورتی که با وردپرس آشنا نیستید: <a href="http://etuts.ir/files/learn-authoring/">آموزش نوشتن مطلب</a> (کلا ۵ دقیقه وقت میگیره).</p>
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
        <p>سایت etuts برای آموزش هست نه دانلود؛ پس اگه نرم افزاری معرفی میکنید، نیازی به آپلود فایلش نیست. کافیه لینک سایتش رو بدید. کلا نیازی به آپلود فایل در سایت ندارید. اما اگه واقعا لازم بود، اول فایل رو zip کنید.</p>
    </div>
<?php }

function faq_asked_questions_authors_function()
{
?>
    <ul>
        <li>
            <h3>چرا مطلب من منتشر نمیشه؟</h3>
            <p>ما به ترتیب مطالب رو بررسی میکنیم و در صف انتشار قرار میدیم. مطالب رو جوری منتشر میکنیم که برای روزهای آینده هم مطلب داشته باشیم. به همین دلیل ممکنه یکم طول بکشه تا منتشر شه.</p>
        </li>
        <li>
            <h3>چه مدت طول میکشه تا مطلبم تایید شه؟</h3>
            <p>حدودا یک تا دو روز. اما شما نیازی نیست که منتظر باشید! اگه مشکلی وجود داشته باشه ما از طریق ربات تلگرام بهتون خبر میدیم.</p>
        </li>
        <li>
            <h3>ارتباط با مدیر سایت</h3>
            <p>از طریق <a href="https://t.me/etutsbot">ربات تلگرام</a></p>
        </li>
    </ul>
<?php }

function author_information_function()
{
    $user_id = get_current_user_id();
    $user    = get_userdata($user_id);
    ?>
    <table class="table-view-widget">
        <tr>
            <td colspan="2">
                <span class="right-icon dashicons dashicons-admin-post text-green"></span>
                <h2 class="top-info"><?php echo count_user_posts($user_id, 'post'); ?> مطلب آموزشی</h2>
                <div class="bellow-desc">تعداد مطالب شما</div>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <span class="right-icon just-text-icon text-blue">$</span>
                <div style="float:left">
                    <form action="<?php echo plugin_dir_url( __FILE__ ).'scripts/checkout-author.php' ?>" method="POST">
                        <input id="bank-account-input" onchange="check_show_checkout_button" type="text" name="bank_account" value="<?php echo get_user_meta($user_id, 'bank_account', 'true'); ?>" placeholder="شماره کارت بانکی" required>
                        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                        <input id="checkout-submit-button" class="button button-primary" type="submit" value="تسویه">
                    </form>
                    <script>
                        function check_show_checkout_button() {
                            var checkout_submit_button = document.getElementById('checkout-submit-button');
                            var bank_account_input = document.getElementById('bank-account-input');
                            var bank_account = bank_account_input.value;
                            if (bank_account.length === 16) {
                                checkout_submit_button.disabled = true;
                            } else {
                                checkout_submit_button.disabled = false;
                            }
                        }
                        document.onload(function() {
                            check_show_checkout_button();
                        });
                    </script>
                </div>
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
        <b>توجه:</b> مطلب شما باید در چهارچوب های زیر قرار گیرد. در صورت نقض هر یک، مدیر سایت حق حذف یا ویرایش مطلب را دارد.
    </div>
    <ol>
        <li>مطلب <b>آموزشی</b> باشد (نه نقد و بررسی یا خبر)</li>
        <li>موضوع مطلب در دسته بندی های سایت باشد.</li>
        <li>مطلب باید تصویر شاخص داشته باشد.</li>
        <li>باید از تصاویر و عنوان ها استفاده کنید.</li>
        <li>دسته بندی باید دقیق انتخاب شود.</li>
    </ol>
    <div class="warning-box">
        <b>توجه:</b> در صورت نقض هر یک از موارد زیر، مدیر سایت حق هر گونه عملی (حذف اکانت کاربر، حذف مطالب، حذف یا کسر حقوق و...) را دارد.
    </div>
    <ol>
        <li>کپی از سایت های ایرانی.</li>
        <li>ترجمه ی با استفاده از ابزارهای مترجم.</li>
        <li>قرار دادن لینک بی ربط.</li>
        <li>هر گونه تبلیغ</li>
        <li>توهین به کاربران سایت.</li>
        <li>انتشار مطلب با موضوعات مغایر با قوانین جمهوری اسلامی ایران.</li>
    </ol>
    <div class="warning-box">
        <b>توجه:</b> قوانین زیر را باید بپذیرید.
    </div>
    <ol>
        <li>باید به پیام هایی که از طریق ربات تلگرام ارسال میشود عمل کنند.</li>
        <!-- <li>حقوق شما باید حداقل ۳۰۰۰۰ تومان باشد تا بتوانید درخواست تسویه حساب کنید.</li> -->
        <li>اگر بعد از ۳ بار تذکر هر یک از مدیران سایت به شما (برای ویرایش مطلب، کامنت، تاپیک یا...) از سمت شما عملی صورت نگیرد، مدیر سایت حق هر عملی را دارد.</li>
    </ol>
<?php }

/*
Disable Default Dashboard Widgets
@ https://digwp.com/2014/02/disable-default-dashboard-widgets/
 */
function disable_default_dashboard_widgets_v()
{
    global $wp_meta_boxes;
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
