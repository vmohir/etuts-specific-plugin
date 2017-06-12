<?php

// Creating the widget 
class recent_posts_thumbnail_widget extends WP_Widget {

	function __construct() {
		parent::__construct(
		// Base ID of your widget
		'recent_posts_thumb_widget', 

		// Widget name will appear in UI
		__('Recent posts with thumbnail', 'etuts-specific-plugin'), 

		// Widget description
		array( 'description' => __( 'Recent posts thumb widget', 'etuts-specific-plugin' ), ) );
	}

	// Creating widget front-end
	// This is where the action happens
	public function widget( $args, $instance ) {
		$title = apply_filters( 'widget_title', $instance['title'] );
		
		// before and after widget arguments are defined by themes
		// before widget
		echo $args['before_widget'];
		if ( ! empty( $title ) )
		echo $args['before_title'] . $title . $args['after_title'];

		// This is where you run the code and display the output
		$recent_posts = wp_get_recent_posts( array(
			'numberposts' => 5,
			'post_status' => 'publish'
		));
		if ( count($recent_posts) != 0 ) {
			echo '<ul class="recent-posts-thumb-widget">';
			foreach( $recent_posts as $recent ) {
				echo '<li class="clearfix"><a href="' . get_permalink($recent["ID"]) . '" title="'.esc_attr($recent["post_title"]).'" >';

		    	if ( has_post_thumbnail($recent["ID"]) ) {
					echo get_the_post_thumbnail($recent["ID"], 'widget-post-list-thumb');
				}

				echo '<h3>'.$recent["post_title"].'</h3>';

				$categories = get_the_category($recent["ID"]);
				// if (current_user_can('administrator'))
				// 	var_dump($categories);
				if ( ! empty( $categories ) ) {
					echo '<p><span>' . esc_html( $categories[0]->name ) . '</span></p>';
				}

				echo '</a></li>';
			}
			echo '</ul>';
		}

		// after the widget
		echo $args['after_widget'];
	}
			
	// Widget Backend 
	public function form( $instance ) {
		if ( isset( $instance[ 'title' ] ) ) {
			$title = $instance[ 'title' ];
		}
		else {
			$title = __( 'Recent posts', 'etuts-specific-plugin' );
		}
		// Widget admin form
		?>
		<p>
			<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php _e( 'Title:' ); ?></label> 
			<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" />
		</p>
		<?php 
	}
		
	// Updating widget replacing old instances with new
	public function update( $new_instance, $old_instance ) {
		$instance = array();
		$instance['title'] = ( ! empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
		return $instance;
	}
} // Class recent_posts_thumbnail_widget ends here

// Register and load the widget
function recent_posts_thumbnail_load_widget() {
	register_widget( 'recent_posts_thumbnail_widget' );
}
add_action( 'widgets_init', 'recent_posts_thumbnail_load_widget' );

?>