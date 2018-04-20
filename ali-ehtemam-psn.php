<?php
add_action('woocommerce_order_status_changed', array($this, 'payment_complete_notif_ali_ehtemam'), 99, 3);
function payment_complete_notif_ali_ehtemam($order_id, $old_status, $new_status)
{
    if ($new_status == "completed") {
        $t = $this->generate_order_file($order_id);
        debug_vmoh_test($t);
    }
}
