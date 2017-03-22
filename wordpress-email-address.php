<?php 

// change wordpress email address
function xyz_filter_wp_mail_from($email){
	return "noreply@etuts.ir";
}
add_filter("wp_mail_from", "xyz_filter_wp_mail_from");

// change wordpress email from name
function xyz_filter_wp_mail_from_name($from_name){
	return "etuts.ir دنیای آموزش های تکنولوژی";
}
add_filter("wp_mail_from_name", "xyz_filter_wp_mail_from_name");

?>