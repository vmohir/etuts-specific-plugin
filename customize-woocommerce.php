<?php 
// -------------------- START WooCommerce -------------------- //
// add toman in woocommerce prices
if ( in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {
    add_filter( 'woocommerce_currencies', 'add_my_currency' );
	function add_my_currency( $currencies ) {
	     $currencies['IRT'] = __( 'تومان ایران', 'woocommerce' );
	     return $currencies;
	}
	add_filter('woocommerce_currency_symbol', 'add_my_currency_symbol', 10, 2);
	function add_my_currency_symbol( $currency_symbol, $currency ) {
	     switch( $currency ) {
	          case 'IRT': $currency_symbol = 'تومان'; break;
	     }
	     return $currency_symbol;
	}
}

// remove breadcrumbs
remove_action( 'woocommerce_before_main_content','woocommerce_breadcrumb', 20, 0);
// -------------------- END WooCommerce -------------------- //
?>