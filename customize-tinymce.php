<?php 
// The TinyMCE "Code" and "table" button
add_filter('mce_external_plugins', 'my_mce_external_plugins');
function my_mce_external_plugins($plugins) {

	$plugins['codesample'] = plugin_dir_url( __FILE__ ) . 'tinymce-plugins/codesample/codesample.min.js';
	$plugins['table'] = plugin_dir_url( __FILE__ ) . 'tinymce-plugins/table.min.js';
	return $plugins;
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

// In wordpress editor, make Wordpress category chooser parent toggler
function super_category_toggler() { ?>
	<script>
		var $cats_input = jQuery("#categorychecklist .selectit input");
		var $all_children = jQuery("#categorychecklist .children");
		$all_children.hide();
		var $checked_inputs = jQuery("#categorychecklist .selectit input:checked");
		$checked_inputs.parent().siblings(".children").show();
		$cats_input.change(function() {
		    var $the_input = jQuery(this);
		    var $children = $the_input.parent().siblings(".children");
		    var ischecked = $the_input.is(":checked");
		    if (!ischecked) {
		    	$children.find("input:checked").attr("checked", false);
		    	$children.find(".children").hide();
		    	$children.hide();
		    } else {
		    	$children.show();
		    }
		});
	</script>
<?php }
add_action('admin_footer-post.php', 'super_category_toggler');
add_action('admin_footer-post-new.php', 'super_category_toggler');


?>