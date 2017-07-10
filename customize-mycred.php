<?php

// helping functions 
function post_has_already_been_published($ID) {
	global $wpdb;
	$pub_index = get_post_meta($ID, 'mycred_post_has_been_published', true);
    if( empty( $pub_index ) && ! wp_is_post_revision( $ID ) ) {
        update_post_meta($ID, 'mycred_post_has_been_published', 0);
        $pub_index = 0;
    } else {
    	$pub_index = (int) $pub_index;
    	$pub_index++;
    	update_post_meta( $ID, 'mycred_post_has_been_published', $pub_index );
    }
    return ($pub_index > 2) ? false : true;
}

// myCred Exclude subscribers
/*add_filter( 'mycred_exclude_user', 'mycred_pro_exclude_by_role', 10, 2 );
function mycred_pro_exclude_by_role( $exclude, $user_id ) {
	if ( ! user_can( $user_id, 'delete_posts' ) ) return true;
	return $exclude;
}*/
// image count hook
add_filter( 'mycred_setup_hooks', 'image_count_hook' );
function image_count_hook( $installed ) {
	$installed['images_count_hook'] = array(
		'title'       => 'images count for published posts',
		'description' => 'when user publishes a post, counts the number of images',
		'callback'    => array( 'images_in_post_hook' )
	);
	return $installed;
}
add_action('mycred_init', 'load_image_count_hook' );
function load_image_count_hook() {
	class images_in_post_hook extends myCRED_Hook {
	// Construct
	function __construct( $hook_prefs, $type = 'mycred_default' ) {
		parent::__construct( array(
			'id'       => 'number_of_images_in_post',
			'defaults' => array(
				'image_count' => array(
					'creds'   => 70,
					'log'     => '%plural% برای محتوای مطلب شما'
				),
			)
		), $hook_prefs, $type );
	}
	// Hook into WordPress
	public function run() {
		if ( $this->prefs['image_count']['creds'] != 0 )
			add_action( 'transition_post_status', array( $this, 'count_images_in_post' ), 30, 3 );
	}

	// Check if the user qualifies for points
	public function count_images_in_post( $new_status, $old_status, $post ) {
		$ID = $post->ID;
		$user_id = $post->post_author;
		$post_type = $post->post_type;
		
		// Check for exclusions
		if ( $this->core->exclude_user( $user_id ) === true ) return;

		// post is newly published
		// if (post_has_already_been_published($ID)) return;
		if ( ! ($new_status == 'publish'  &&  $old_status != 'publish' && $old_status != 'private') ) return;
		if ( $post_type != 'post' ) return;
		// Make sure this is unique event
		if ( $this->core->has_entry( 'images_post_count', $post_id, $user_id ) ) return;

		$attachments = get_children( array( 'post_parent' => $ID, 'post_status' => 'inherit', 'post_type' => 'attachment', 'post_mime_type' => 'image', 'order' => 'ASC', 'orderby' => 'menu_order ID' ) );
		$total_attachments = count( $attachments );
			
		

		// Execute
		$this->core->add_creds(
			'images_post_count',
			$user_id,
			$this->prefs['image_count']['creds'] * $total_attachments,
			$this->prefs['image_count']['log'] . " در " . $post->post_title,
			$post_id,
			'',
			$this->mycred_type
		);
	}
		// Add Settings
	public function preferences() {
			// Our settings are available under $this->prefs
			$prefs = $this->prefs; ?>

	<label class="subheader" for="<?php echo $this->field_id( array('image_count' => 'creds') ); ?>"><?php echo $this->core->plural(); ?></label>
	<ol>
		<li>
			<div class="h2"><input type="text" name="<?php echo $this->field_name( array('image_count' => 'creds') ); ?>" id="<?php echo $this->field_id( array('image_count' => 'creds') ); ?>" value="<?php echo $this->core->number( $prefs['image_count']['creds'] ); ?>" size="8" /></div>
		</li>
	</ol>
	<label class="subheader" for="<?php echo $this->field_id( array('image_count' => 'log') ); ?>"><?php _e( 'Log template', 'mycred' ); ?></label>
	<ol>
		<li>
			<div class="h2"><input type="text" name="<?php echo $this->field_name( array('image_count' => 'log') ); ?>" id="<?php echo $this->field_id( array('image_count' => 'log') ); ?>" value="<?php echo $prefs['log']; ?>" class="long" /></div>
		</li>
	</ol>
	<?php }
		// Sanitize Preferences
	/*public function sanitise_preferences( $data ) {
		if ( isset( $data['limit'] ) && isset( $data['limit_by'] ) ) {
			$limit = sanitize_text_field( $data['limit'] );
			if ( $limit == '' ) $limit = 0;
			$data['limit'] = $limit . '/' . $data['limit_by'];
			unset( $data['limit_by'] );
		}
		return $data;
	}*/
}
}
// word count hook
add_filter( 'mycred_setup_hooks', 'word_count_hook' );
function word_count_hook( $installed ) {
	$installed['words_count_hook'] = array(
		'title'       => 'words count for published posts',
		'description' => 'when user publishes a post, counts the number of words',
		'callback'    => array( 'words_in_post_hook' )
	);
	return $installed;
}
add_action( 'mycred_load_hooks', 'load_word_count_hook' );
function load_word_count_hook() {
	class words_in_post_hook extends myCRED_Hook {
		// Construct
		function __construct( $hook_prefs, $type ) {
			parent::__construct( array(
				'id'       => 'number_of_words_in_post',
				'defaults' => array(
					'creds'   => 4,
					'log'     => '%plural% برای میزان کیفیت مطلب شما'
				)
			), $hook_prefs, $type );
		}
		// Hook into wordPress
		public function run() {
			add_action( 'transition_post_status', array( $this, 'count_words_in_post' ), 30, 3 );
		}

		// Check if the user qualifies for points
		public function count_words_in_post( $new_status, $old_status, $post ) {
			$ID = $post->ID;
			$user_id = $post->post_author;

			// Check for exclusions
			if ( $this->core->exclude_user( $user_id ) === true ) return;

			// post is newly published
			// if (post_has_already_been_published($ID)) return;
			if ( ! ($new_status == 'publish'  &&  $old_status != 'publish' && $old_status != 'private') ) return;
			if ( $post_type != 'post' ) return;
			// Make sure this is unique event
			if ( $this->core->has_entry( 'images_post_count', $post_id, $user_id ) ) return;

			$post_content = $post->post_content;
			//trim it & remove tags
			$post_content = trim(strip_tags(html_entity_decode($post_content,ENT_QUOTES)));
			// replace multiple (one ore more) line breaks with a single space
			$post_content = preg_replace("/[\n]+/", " ", $post_content);
			// replace multiple (one ore more) spaces with a separator post_content (@SEPARATOR@)
			$post_content = preg_replace("/[\s]+/", "@SEPARATOR@", $post_content);
			// explode the separator post_content (@SEPARATOR@) and get the array
			$post_content_array = explode('@SEPARATOR@', $post_content);
			// get the numbers of the array/words
			$words_count = count($post_content_array);
  			
  			// Execute
			$this->core->add_creds(
				'words_post_count',
				$user_id,
				$this->prefs['creds'] * $words_count,
				$this->prefs['log'] . " در " . $post->post_title,
				$post_id,
				'',
				$this->mycred_type
			);
		}
			// Add Settings
		public function preferences() {
				// Our settings are available under $this->prefs
				$prefs = $this->prefs; ?>

		<label class="subheader" for="<?php echo $this->field_id( 'creds' ); ?>">Post View</label>
		<ol>
			<li>
				<div class="h2"><input type="text" name="<?php echo $this->field_name( 'creds' ); ?>" id="<?php echo $this->field_id( 'creds' ); ?>" value="<?php echo $this->core->format_number( $prefs['creds'] ); ?>" size="8" /></div>
			</li>
		</ol>
		<label class="subheader"><?php _e( 'Log template', 'mycred' ); ?></label>
		<ol>
			<li>
				<div class="h2"><input type="text" name="<?php echo $this->field_name( 'log' ); ?>" id="<?php echo $this->field_id( 'log' ); ?>" value="<?php echo $prefs['log']; ?>" class="long" /></div>
			</li>
		</ol>
		
		<?php }
			// Sanitize Preferences
		public function sanitise_preferences( $data ) {
			if ( isset( $data['limit'] ) && isset( $data['limit_by'] ) ) {
				$limit = sanitize_text_field( $data['limit'] );
				if ( $limit == '' ) $limit = 0;
				$data['limit'] = $limit . '/' . $data['limit_by'];
				unset( $data['limit_by'] );
			}
			return $data;
		}
	}
}
// post frequent publish hook
/*
add_filter( 'mycred_setup_hooks', 'frequent_publish_hook' );
function frequent_publish_hook( $installed ) {
	$installed['frequent_publish_hook'] = array(
		'title'       => 'points for frequently publishing posts',
		'description' => 'when user publishes a post, if it\'s published within 24 hours give points',
		'callback'    => array( 'frequent_publish_hook' )
	);
	return $installed;
}
add_action( 'mycred_load_hooks', 'load_frequent_publish_hook' );
function load_frequent_publish_hook() {
	class frequent_publish_hook extends myCRED_Hook {
		// Construct
		function __construct( $hook_prefs, $type ) {
			parent::__construct( array(
				'id'       => 'frequent_publish_post',
				'defaults' => array(
					'creds'   => 1000,
					'log'     => '%plural% برای انتشار مطلب روزانه'
				)
			), $hook_prefs, $type );
		}
		// Hook into WordPress
		public function run() {
			add_action( 'transition_post_status', array( $this, 'frequent_publishing_post' ), 30, 3 );
		}

		// Check if the user qualifies for points
		public function frequent_publishing_post( $new_status, $old_status, $post ) {
			$ID = $post->ID;
			$user_id = $post->post_author;
			// Check for exclusions
			if ( $this->core->exclude_user( $user_id ) === true ) return;

			// post is newly published
			// if (post_has_already_been_published($ID)) return;
			if ( ! ($new_status == 'publish'  &&  $old_status != 'publish' && $old_status != 'private') ) return;
			if ( $post_type != 'post' ) return;

			$author_id = $user_id;

			$args = array(
			    'post_type'      => 'post',
			    'author'         => $author_id,
			    'posts_per_page' => 2,
			);

			$query      = new WP_Query( $args );
			$last_posts = $query->get_posts(); // Array of post objects

			$last_post        = $last_posts[0]; // The most recent post object
			$second_last_post = $last_posts[1]; // The second most recent post object

			$last_post_date        = $last_post->post_date_gmt;
			$second_last_post_date = $second_last_post->post_date_gmt;

			$last_post_date        = strtotime( $last_post_date );
			$second_last_post_date = strtotime( $second_last_post_date );

			if ( ( $last_post_date - $post_date ) > 24*60*60 + 6*60*60 )
			    return;
  			
  			// Execute
			$this->core->add_creds(
				'frequent_publish_post',
				$user_id,
				$this->prefs['creds'],
				// $this->prefs['creds'],
				$this->prefs['log'] . " در " . $post->post_title,
				// $this->prefs['log'],
				0,
				'',
				$m
			);
		}
			// Add Settings
		public function preferences() {
				// Our settings are available under $this->prefs
				$prefs = $this->prefs; ?>

		<label class="subheader"><?php echo $this->core->plural(); ?></label>
		<ol>
			<li>
				<div class="h2"><input type="text" name="<?php echo $this->field_name( 'creds' ); ?>" id="<?php echo $this->field_id( 'creds' ); ?>" value="<?php echo $this->core->format_number( $prefs['creds'] ); ?>" size="8" /></div>
			</li>
		</ol>
		<label class="subheader"><?php _e( 'Log template', 'mycred' ); ?></label>
		<ol>
			<li>
				<div class="h2"><input type="text" name="<?php echo $this->field_name( 'log' ); ?>" id="<?php echo $this->field_id( 'log' ); ?>" value="<?php echo $prefs['log']; ?>" class="long" /></div>
			</li>
		</ol>
		<?php }
			// Sanitize Preferences
		public function sanitise_preferences( $data ) {
			if ( isset( $data['limit'] ) && isset( $data['limit_by'] ) ) {
				$limit = sanitize_text_field( $data['limit'] );
				if ( $limit == '' ) $limit = 0;
				$data['limit'] = $limit . '/' . $data['limit_by'];
				unset( $data['limit_by'] );
			}
			return $data;
		}

	}
}
*/
/*
// post views hook
add_filter( 'mycred_setup_hooks', 'register_wp_postviews_hook_in_mycred' );
function register_wp_postviews_hook_in_mycred( $installed ) {
	$installed['wp_postviews'] = array(
		'title'       => 'WP Postviews',
		'description' => 'This hook awards / deducts points for post views via the WP Postviews plugin.',
		'callback'    => array( 'myCRED_Hook_WP_Postviews' )
	);
	return $installed;
}
if ( class_exists( 'myCRED_Hook' ) ) :
	class myCRED_Hook_WP_Postviews extends myCRED_Hook {
		// Construct
		function __construct( $hook_prefs, $type = 'mycred_default' ) {
			parent::__construct( array(
				'id'       => 'wp_postviews',
				'defaults' => array(
					'creds'  => 1,
					'log'    => '%plural% for post view',
					'limit'  => 0
				)
			), $hook_prefs, $type );
		}

		public function run() {
			add_action( 'unique_postview_increase',      array( $this, 'new_view' ) );
		}
		public function new_view() {
			global $post;
			$this->process_new_view( $post );
		}
		protected function process_new_view( $post ) {
			// Check for exclusions
			if ( $this->core->exclude_user( $post->post_author ) ) return;

			// Payout if not over limit
			if ( ! $this->over_hook_limit( '', 'postview', $post->post_author ) )
				$this->core->add_creds(
					'postview',
					$post->post_author,
					$this->prefs['creds'],
					$this->prefs['log'],
					$post->ID,
					array( 'ref_type' => 'post' ),
					$this->mycred_type
				);
		}
		public function preferences() {

			$prefs = $this->prefs;

?>
<label class="subheader" for="<?php echo $this->field_id( 'creds' ); ?>"><?php _e( 'Post View', 'textdomain' ); ?></label>
<ol>
	<li>
		<div class="h2"><input type="text" name="<?php echo $this->field_name( 'creds' ); ?>" id="<?php echo $this->field_id( 'creds' ); ?>" value="<?php echo $this->core->format_number( $prefs['creds'] ); ?>" size="8" /></div>
	</li>
	<li>
		<label for="<?php echo $this->field_id( 'limit' ); ?>"><?php _e( 'Limit', 'textdomain' ); ?></label>
		<?php echo $this->hook_limit_setting( $this->field_name( 'limit' ), $this->field_id( 'limit' ), $prefs['limit'] ); ?>
	</li>
	<li class="empty">&nbsp;</li>
	<li>
		<label for="<?php echo $this->field_id( 'log' ); ?>"><?php _e( 'Log template', 'textdomain' ); ?></label>
		<div class="h2"><input type="text" name="<?php echo $this->field_name( 'log' ); ?>" id="<?php echo $this->field_id( 'log' ); ?>" value="<?php echo esc_attr( $prefs['log'] ); ?>" class="long" /></div>
		<span class="description"><?php echo $this->core->available_template_tags( array( 'general', 'post' ) ); ?></span>
	</li>
</ol>
<?php
		}
		public function sanitise_preferences( $data ) {
			if ( isset( $data['limit'] ) && isset( $data['limit_by'] ) ) {
				$limit = sanitize_text_field( $data['limit'] );
				if ( $limit == '' ) $limit = 0;
				$data['limit'] = $limit . '/' . $data['limit_by'];
				unset( $data['limit_by'] );
			}
			return $data;
		}
	}
endif;
*/
