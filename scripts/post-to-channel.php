<?php 

// this script will send the post to telegram channel

if (!isset($_GET['post_id']))
	die;
require_once( explode( "wp-content" , __FILE__ )[0] . "wp-load.php" );
echo "vahid";
$id = $_GET['post_id'];
$post = get_post( $id );
on_scheduled_post_published($post);
// header('Location: ' . get_admin_url() . 'post.php?post='.$id.'&action=edit');
exit();
