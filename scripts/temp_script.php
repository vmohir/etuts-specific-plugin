<?php 

require_once( explode( "wp-content" , __FILE__ )[0] . "wp-load.php" );
$theUser = new WP_User(36);
$theUser->add_role( 'vendor' );
