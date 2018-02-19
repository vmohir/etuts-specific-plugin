<?php
class recent_posts_thumbnail_widget extends WP_Widget
{

    public function __construct()
    {
        parent::__construct(
            // Base ID of your widget
            'recent_posts_thumb_widget',

            // Widget name will appear in UI
            __('Recent posts with thumbnail', 'etuts-specific-plugin'),

            // Widget description
            array('description' => __('Recent posts thumb widget', 'etuts-specific-plugin')));
    }

    // Creating widget front-end
    public function widget($args, $instance)
    {
        $title = apply_filters('widget_title', $instance['title']);

        // before and after widget arguments are defined by themes
        // before widget
        echo $args['before_widget'];
        if (!empty($title)) {
            echo $args['before_title'] . $title . $args['after_title'];
        }

        // This is where you run the code and display the output
        $recent_posts = wp_get_recent_posts(array(
            'numberposts' => 5,
            'post_status' => 'publish',
        ));
        if (count($recent_posts) != 0) {
            echo '<ul class="recent-posts-thumb-widget">';
            foreach ($recent_posts as $recent) {
                echo '<li class="clearfix"><a href="' . get_permalink($recent["ID"]) . '" title="' . esc_attr($recent["post_title"]) . '" >';

                if (has_post_thumbnail($recent["ID"])) {
                    echo get_the_post_thumbnail($recent["ID"], 'widget-post-list-thumb');
                }

                echo '<h3>' . $recent["post_title"] . '</h3>';

                $categories = get_the_category($recent["ID"]);
                // if (current_user_can('administrator'))
                //     var_dump($categories);
                if (!empty($categories)) {
                    echo '<p><span>' . esc_html($categories[0]->name) . '</span></p>';
                }

                echo '</a></li>';
            }
            echo '</ul>';
        }

        // after the widget
        echo $args['after_widget'];
    }

    // Widget Backend
    public function form($instance)
    {
        if (isset($instance['title'])) {
            $title = $instance['title'];
        } else {
            $title = __('Recent posts', 'etuts-specific-plugin');
        }
        // Widget admin form
        ?>
		<p>
			<label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Title:');?></label>
			<input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
		</p>
		<?php
}

    // Updating widget replacing old instances with new
    public function update($new_instance, $old_instance)
    {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? strip_tags($new_instance['title']) : '';
        return $instance;
    }
}

class pure_html_widget extends WP_Widget
{

    public function __construct()
    {
        parent::__construct(
            // Base ID of your widget
            'pure_html_widget',

            // Widget name will appear in UI
            __('Pure HTML', 'etuts-specific-plugin'),

            // Widget description
            array('description' => __('Pure HTML', 'etuts-specific-plugin')));
    }

    // Creating widget front-end
    public function widget($args, $instance)
    {
        extract($args);
        $css_class = $instance['css_class'];
        $pure_html_content = $instance['pure_html_content'];

        // before and after widget arguments are defined by themes
        if (strpos($before_widget, 'class') === false) {
            // include closing tag in replace string
            $before_widget = str_replace('>', 'class="' . $css_class . '">', $before_widget);
        }
        // there is 'class' attribute - append width value to it
        else {
            $before_widget = str_replace('class="', 'class="' . $css_class . ' ', $before_widget);
        }
        echo $before_widget;
        echo $pure_html_content;
        echo $after_widget;
    }

    // Widget Backend
    public function form($instance)
    {

        $css_class = (isset($instance['css_class'])) ? $instance['css_class'] : __('css-class', 'etuts-specific-plugin');
        $pure_html_content = (isset($instance['pure_html_content'])) ? $instance['pure_html_content'] : '';
        // Widget admin form
        ?>
		<p>
			<label for="<?php echo $this->get_field_id('css_class'); ?>"><?php _e('CSS Class:', 'etuts-specific-plugin');?></label>
			<input class="widefat" id="<?php echo $this->get_field_id('css_class'); ?>" name="<?php echo $this->get_field_name('css_class'); ?>" type="text" value="<?php echo esc_attr($css_class); ?>" />
		</p>
		<p>
			<label for="<?php echo $this->get_field_id('pure_html_content'); ?>"><?php _e('Pure HTML:', 'etuts-specific-plugin');?></label>
			<textarea dir="ltr" class="widefat" id="<?php echo $this->get_field_id('pure_html_content'); ?>" name="<?php echo $this->get_field_name('pure_html_content'); ?>" cols="30" rows="10"><?php echo esc_attr($pure_html_content); ?></textarea>
		</p>
		<?php
}

    // Updating widget replacing old instances with new
    public function update($new_instance, $old_instance)
    {
        $instance = array();
        $instance['css_class'] = (!empty($new_instance['css_class'])) ? strip_tags($new_instance['css_class']) : '';
        $instance['pure_html_content'] = (!empty($new_instance['pure_html_content'])) ? $new_instance['pure_html_content'] : '';
        return $instance;
    }
}

class social_icons_widget extends WP_Widget
{

    public function __construct()
    {
        parent::__construct(
            // Base ID of your widget
            'social_icons_widget',

            // Widget name will appear in UI
            __('Social icons', 'etuts-specific-plugin'),

            // Widget description
            array('description' => __('Social icons', 'etuts-specific-plugin')));
    }

    // Creating widget front-end
    public function widget($args, $instance)
    {
        extract($args);

        echo $before_widget;
        ?>
		<ul id="site-special-pages">
			<li><a href="http://t.me/etuts"><i class="fa fa-paper-plane fa-fw" style="color: #24b5f3;" aria-hidden="true"></i></a></li>
			<li><a href="http://etuts.ir/feed/"><i class="fa fa-rss fa-fw" style="color: #ff9800;" aria-hidden="true"></i></a></li>
			<li><a href="http://instagram.com/etuts.ir/"><i class="fa fa-instagram fa-fw" style="color: #2e5e86;" aria-hidden="true"></i></a></li>
			<li><a href="http://twitter.com/etuts_ir"><i class="fa fa-twitter fa-fw" style="color: #00aff1;" aria-hidden="true"></i></a></li>
			<li><a title="آپارات" href="http://www.aparat.com/etuts.ir" target="_blank" rel="noopener"><img style="margin-top: -6px;" src="http://etuts.ir/wp-content/themes/etuts/images/aparat.png" alt="aparat-etuts" width="23px" /></a></li>
		</ul>
		<?php
echo $after_widget;
    }

    // Widget Backend
    public function form($instance)
    {
        // Widget admin form
         ?>
		<p>
			Social icons
		</p>
		<?php
}

    // Updating widget replacing old instances with new
    public function update($new_instance, $old_instance)
    {
        return $new_instance;
    }
}

class quick_report_widget extends WP_Widget
{

    public function __construct()
    {
        parent::__construct(
            // Base ID of your widget
            'quick_report_widget',

            // Widget name will appear in UI
            __('Quick report form', 'etuts-specific-plugin'),

            // Widget description
            array('description' => __('Quick report form', 'etuts-specific-plugin')));
    }

    // Creating widget front-end
    public function widget($args, $instance)
    {
        extract($args);
        $title = apply_filters('widget_title', $instance['title']);

        // before and after widget arguments are defined by themes
        // before widget
        echo $before_widget;
        if (!empty($title)) {
            echo $before_title . $title . $after_title;
        }
        ?>
		<div>
			<form action="<?php echo plugin_dir_url(__FILE__) . 'scripts/quick-report-form.php' ?>" method="POST" id="quick-report-form" class="compact-form">
				<?php var_export(get_userdata(1), true);?>
				<textarea name="message_text" id="" cols="30" rows="4"></textarea>
				<input name="submite" type="submit" value="<?php _e('submit', 'etuts-specific-plugin');?>">
				<input type="text" name="spamtrap" style="display: none;">
			</form>
		</div>
		<?php
echo $after_widget;
    }

    // Widget Backend
    public function form($instance)
    {
        if (isset($instance['title'])) {
            $title = $instance['title'];
        } else {
            $title = __('Quick report form', 'etuts-specific-plugin');
        }
        // Widget admin form
         ?>
		<p>
			<label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Title:');?></label>
            <p>این فرم برای گزارش اشکال هست و پاسخی به گزارشات شما داده نخواهد شد. برای ارتباط با ما از طریق <a href="http://etuts.ir/contact">فرم تماس</a> یا <a href="http://t.me/etutsbot">ربات تلگرام</a> اقدام کنید.</p>
			<input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
		</p>
		<?php
}

    // Updating widget replacing old instances with new
    public function update($new_instance, $old_instance)
    {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? strip_tags($new_instance['title']) : '';
        return $instance;
    }
}

class quick_links_widget extends WP_Widget
{

    public function __construct()
    {
        parent::__construct(
            // Base ID of your widget
            'quick_links_widget',

            // Widget name will appear in UI
            __('Quick Links', 'etuts-specific-plugin'),

            // Widget description
            array('description' => __('Quick Links', 'etuts-specific-plugin')));
    }

    // Creating widget front-end
    public function widget($args, $instance)
    {
        extract($args);

        echo $before_widget;
        ?>
		<div style="text-align: center;">
			<a class="vmoh-banners" data-bottom="بازدید بسیار" data-top="به اسم شما" href="http://etuts.ir/new-post" id="write-guest-post" style="color: #ff3a3a;text-shadow: #ff3a3a;transition: all .4s 2s ease;" target="_blank">
				<i class="fa fa-pencil">
				</i>
				<span>
					مطلب بنویسید
				</span>
			</a>
			<a class="vmoh-banners" data-bottom="فارسی" data-top="0 تا 100 فتوشاپ" href="http://etuts.ir/?p=10299" id="ps-vid-tuts" style="color: #ff7600;text-shadow: 0 5px 10px rgba(47,118,161,0.3);transition: all .4s 2s ease;" target="_blank">
				<span>
					فیلم آموزش فتوشاپ
				</span>
				<i class="fa fa-paint-brush">
				</i>
			</a>
			<a class="vmoh-banners" data-bottom="فارسی" data-top="طراحی سایت" href="http://etuts.ir/?p=10323" id="web-design-vid-tuts" style="color: #0084d2;text-shadow: 0 5px 10px rgba(47,118,161,0.3);transition: all .4s 2s ease;" target="_blank">
				<i class="fa fa-html5">
				</i>
				<span>
					فیلم آموزش طراحی وب
				</span>
			</a>
			<a class="vmoh-banners" data-bottom="تیم پاسخگویی" data-top="پرسش و پاسخ" href="http://etuts.ir/ask" id="ask-question-in-forum" style="color: #48ad26;text-shadow: 0 5px 10px rgba(72, 173, 38, 0.3);transition: all .4s 2s ease;" target="_blank">
				<span>
					سوالتان را از ما بپرسید
				</span>
				<i class="fa fa-question">
				</i>
			</a>
		</div>

		<?php
echo $after_widget;
    }

    // Widget Backend
    public function form($instance)
    {
        // Widget admin form
         ?>
		<p>
			Social icons
		</p>
		<?php
}

    // Updating widget replacing old instances with new
    public function update($new_instance, $old_instance)
    {
        return $new_instance;
    }
}

// Register and load the widgets
function register_my_custom_widgets()
{
    register_widget('recent_posts_thumbnail_widget');
    register_widget('pure_html_widget');
    register_widget('social_icons_widget');
    register_widget('quick_links_widget');
    register_widget('quick_report_widget');
}
add_action('widgets_init', 'register_my_custom_widgets');
