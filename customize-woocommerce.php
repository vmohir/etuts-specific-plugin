<?php
// -------------------- START WooCommerce -------------------- //

add_filter('woocommerce_billing_fields', 'wpb_custom_billing_fields');
function wpb_custom_billing_fields($fields = array())
{
    $address_fields['billing_address_2']['required'] = false;
    unset($fields['billing_company']);
    unset($fields['billing_address_2']);
    return $fields;
}

add_filter('woocommerce_checkout_fields', 'custom_override_checkout_fields');
function custom_override_checkout_fields($fields)
{
    unset($fields['billing']['billing_address_2']);
    unset($fields['billing']['billing_company']);
    return $fields;
}

add_filter('woocommerce_default_address_fields', 'custom_override_default_address_fields');
function custom_override_default_address_fields($address_fields)
{
    $address_fields['address_2']['required'] = false;
    return $address_fields;
}
// add toman in woocommerce prices
if (in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {
    add_filter('woocommerce_currencies', 'add_my_currency');
    function add_my_currency($currencies)
    {
        $currencies['IRT'] = __('Tooman Iran', 'woocommerce');
        return $currencies;
    }
    add_filter('woocommerce_currency_symbol', 'add_my_currency_symbol', 10, 2);
    function add_my_currency_symbol($currency_symbol, $currency)
    {
        switch ($currency) {
            case 'IRT':$currency_symbol = 'تومان';
                break;
        }
        return $currency_symbol;
    }
}

// remove breadcrumbs
remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20, 0);
// -------------------- END WooCommerce -------------------- //
