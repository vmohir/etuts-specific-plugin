<?php 

add_action( 'admin_init', 'add_site_settings_page' );
function add_site_settings_page() {
	add_settings_section( 'first_section', 'New Theme Options Section', 'theme_section_description','theme_soptions');
	// add_settings_section( 'etuts_site_settings_page', 'Site settings', 'hala_bbeinam', 'Reading' );
	add_theme_page("Theme Customization", "Theme Customization", "edit_theme_options", "theme_soptions", "site_options_page", null, 99);

}
function site_options_page() {
	?>
	<div class="wrap">
		<h1>Custom Theme Options Page</h1>
		<form method="post" action="options.php">
			<?php
	// display all sections for theme_soptions page
			do_settings_sections("theme_soptions");
			submit_button();
			?>
		</form>
	</div>
	<?php
}
function theme_section_description(){
	echo '<p>Theme Option Section</p>';
}
