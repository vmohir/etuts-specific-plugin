<?php 
add_action( 'comment_form_before', 'show_message_before_comment_form', 10);
function show_message_before_comment_form() {
	if (is_page() || is_woocommerce()) return;
	?>
	<p class="symple-box green"><?php _e( 'If you have a question <b>not related</b> to this post, please use the "ask question" tab above', 'etuts-specific-plugin' ); ?></p>
	<?php
}
add_action( 'comment_form_before', 'create_comment_contianer_before', 1);
function create_comment_contianer_before() {
	if (is_page() || is_woocommerce()) return;
	?>
	<div id="respond-topic-tabs">
	<?php
}
add_action( 'comment_form_after', 'create_comment_contianer_after', 200);
function create_comment_contianer_after() {
	if (is_page() || is_woocommerce()) return;
	?>
	</div>
	<?php
}
add_action( 'comment_form_before', 'add_bbpress_quick_topic_comment_form_before', 2);
function add_bbpress_quick_topic_comment_form_before() {
	if (is_page() || is_woocommerce()) return;
	echo do_shortcode( '[symple_tabgroup][/symple_tabgroup]' ); // initialize the symple shortcode plugin
	?>
		<div id="symple-tab-124213" class="symple-tabs ui-tabs ui-widget ui-widget-content ui-corner-all">
			<ul class="ui-tabs-nav symple-clearfix ui-helper-reset ui-helper-clearfix ui-widget-header ui-corner-all" role="tablist">
				<li class="ui-state-default ui-corner-top ui-tabs-active ui-state-active" role="tab" tabindex="0" aria-controls="symple-tab-tab-1" aria-labelledby="ui-id-1" aria-selected="true" aria-expanded="true"><a href="#symple-tab-tab-1" class="ui-tabs-anchor" role="presentation" tabindex="-1" id="ui-id-1"><?php _e( 'Send comment', 'etuts-specific-plugin' ); ?></a></li>
				<li class="ui-state-default ui-corner-top" role="tab" tabindex="-1" aria-controls="symple-tab-tab-2" aria-labelledby="ui-id-2" aria-selected="false" aria-expanded="false"><a href="#symple-tab-tab-2" class="ui-tabs-anchor" role="presentation" tabindex="-1" id="ui-id-2"><?php _e( 'Ask question', 'etuts-specific-plugin' ); ?></a></li>
			</ul>
			<div id="symple-tab-tab-1" class="tab-content symple-clearfix  ui-tabs-panel ui-widget-content ui-corner-bottom" aria-labelledby="ui-id-1" role="tabpanel" aria-hidden="false">

	<?php
}
add_action( 'comment_form_after', 'add_bbpress_quick_topic_comment_form_after', 2);
function add_bbpress_quick_topic_comment_form_after() {
	if (is_page() || is_woocommerce()) return;
	?>
			</div>
			<div id="symple-tab-tab-2" class="tab-content symple-clearfix ui-tabs-panel ui-widget-content ui-corner-bottom" aria-labelledby="ui-id-2" role="tabpanel" aria-hidden="true" style="display: none;">
				<?php bbp_get_template_part( 'form', 'quick-topic' ); ?>
			</div>
		</div>
	<?php
}