<?php 
// -------------------- START tinyMCE -------------------- //
// The TinyMCE "Code" and "table" button
add_filter('mce_external_plugins', 'my_mce_external_plugins');
function my_mce_external_plugins($plugins) {   
	$plugins['codesample'] = get_stylesheet_directory_uri() . '/tinymce-plugins/codesample/codesample.min.js';
	$plugins['table'] = get_stylesheet_directory_uri() . '/tinymce-plugins/table.min.js';
	return $plugins;
}
// load prism js and css files
add_action('wp_enqueue_scripts', 'prism_plugin_files');
function prism_plugin_files() {
	if (is_single()) {
		wp_enqueue_script( 'prism', get_stylesheet_directory_uri() . '/tinymce-plugins/codesample/prism.js' );
		wp_enqueue_style( 'prism', get_stylesheet_directory_uri() . '/tinymce-plugins/codesample/prism.css' );
	}
}
// first row of tinyMCE
function myplugin_tinymce_buttons($buttons) {
	// array_unshift($buttons, 'formatselect'); //Add buttons
	$remove = array('italic','strikethrough','hr','blockquote','kitchen'); //Remove buttons
	return array_diff($buttons,$remove);
}
add_filter('mce_buttons','myplugin_tinymce_buttons');
// second row of tinyMCE
function myplugin_tinymce_buttons_2($buttons) {
	array_unshift($buttons, 'codesample','|','table','|'); //Add buttons
	$remove = array('underline','forecolor','outdent','indent','undo','redo','formatselect','alignjustify','charmap','removeformat'); //Remove buttons
	return array_diff($buttons,$remove);
}
add_filter('mce_buttons_2','myplugin_tinymce_buttons_2');
// -------------------- END tinyMCE -------------------- //

?>