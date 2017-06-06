<?php 

add_action( 'post_submitbox_start', function() {
    echo '<a href="'. plugin_dir_path( dirname( __FILE__ ) ) .'generate.php">Generate file</button>';
});

