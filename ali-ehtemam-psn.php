<?php
// add_action('woocommerce_order_status_changed','payment_complete_notif_ali_ehtemam', 99, 3);
add_action('woocommerce_order_status_processing', 'payment_complete_notif_ali_ehtemam', 10, 1);

function payment_complete_notif_ali_ehtemam($order_id)
{
    global $telegram_bot;
    $vendor_notif_url = $telegram_bot . 'send-order-notifs-vendors.php';
    // debug_vmoh_test($order_id);
    $order = new WC_Order($order_id);
    $order_data = $order->get_data();
    $billing = $order_data['billing'];
    // debug_vmoh_test($order_data);
    $items = $order->get_items();

    $product_title = "";
    foreach ($items as $item) {
        $product_id = $item->get_product_id();
        if ($product_id == '14440' || $product_id == '18193' || $product_id == '21004' || $product_id == '22104') {
            $ali_ehtemam = true;
        }

        $product_name = $item->get_name();
        debug_vmoh_test($product_name);
        debug_vmoh_test($item['data']);
        debug_vmoh_test($order_data);
        // $product_variation_id = $item->get_variation_id();
        $product_title += "به همراه: ";
        $product_title += ($product_id == '14440' ? "اکانت PS Plus" : ($product_id == '18193' ? "اکانت PlayStation Now" : ($product_id == '21004' ? "Battlefield1" : "پکیج اکانت PS NOW و PS PLUS")));
        $product_title += "\n";
    }
    // debug_vmoh_test(ali_ehtemam);

    // debug_vmoh_test($order_data['date_paid']);

    $text = "محصول: " . $product_title . "\n" .
        "سفارش جدید" . ": #" . $order_id . "\n" . ($order_data['customer_note'] != "" ? ("یادداشت خریدار:" . "\n" . $order_data['customer_note'] . "-------------" . "\n") : "") .
        "مبلغ پرداخت شده: " . $order_data['total'] . "\n" .

        "اطلاعات کامل خریدار:" . "\n" .
        $billing['first_name'] . " " . $billing['last_name'] . "\n" .
        $billing['city'] . "\n" .
        $billing['address_1'] . "\n" .
        $billing['postcode'] . "\n" .
        $billing['phone'] . "\n" .
        $billing['email'] . "\n";

    // data for the comment
    $data = [
        'text' => $text,
    ];
    // debug_vmoh_test(['text' => $text]);

    if ($ali_ehtemam) {
        // debug_vmoh_test('4');
        $data['vendor_chat_id'] = -1001379928006;
        wp_remote_post($vendor_notif_url, ['body' => $data]);
        wp_mail('prcgame85@gmail.com', 'سفارش جدید مشتری', $text);
    }
}
