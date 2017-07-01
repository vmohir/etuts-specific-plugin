<?php 

if (!isset($_GET['comment_id']) || !isset($_GET['comment_status']))
	die;
require_once( explode( "wp-content" , __FILE__ )[0] . "wp-load.php" );

$comment_id = $_GET['comment_id'];
$comment_status = $_GET['comment_status'];

wp_set_comment_status( $comment_id, $comment_status );
