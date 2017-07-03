<?php 
if (!isset($_POST['username']) || !isset($_POST['submit']))
	die('m');
require_once( explode( "wp-content" , __FILE__ )[0] . "wp-load.php" );

$username = $_POST['username'];

$user = get_user_by( 'login', $username );
$user->add_role('contributor');

header('Location: ' . get_user_edit_profile_link($user->ID));
