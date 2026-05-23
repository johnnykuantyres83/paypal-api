<?php

require_once __DIR__ . '/../bootstrap.php';

$client = new PayPalClient();
$checkout = new PayPalCheckout($client);

$order = array(
    'name' => 'Customer Name',
    'email' => 'customer@example.com',
    'phone' => '+60 12-999 9999',
    'item_name' => 'Order Integration Example',
    'item_description' => 'Copy this pattern into your own controller or page.',
    'quantity' => 2,
    'item_total' => 40.00,
    'extra_charges' => 5.00,
    'final_amount' => 45.00,
    'order_id' => 'ORDER-' . date('Ymd-His'),
    'custom' => 'integration-example'
);

$fields = $checkout->createPaymentFields($order);

header('Content-Type: text/plain; charset=UTF-8');
foreach ($fields as $key => $value) {
    echo $key . ' = ' . $value . PHP_EOL;
}

