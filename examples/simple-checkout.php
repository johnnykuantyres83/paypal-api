<?php

require_once __DIR__ . '/../bootstrap.php';

$client = new PayPalClient();
$checkout = new PayPalCheckout($client);

echo $checkout->renderAutoSubmit(array(
    'name' => 'Sandbox Buyer',
    'email' => 'buyer@example.com',
    'phone' => '+60 12-000 0000',
    'item_name' => 'Example Product',
    'item_description' => 'Example checkout generated from examples/simple-checkout.php',
    'quantity' => 1,
    'item_total' => 15.00,
    'extra_charges' => 2.50,
    'final_amount' => 17.50,
    'order_id' => 'EXAMPLE-' . date('Ymd-His'),
    'remark' => 'Generated example',
    'custom' => 'example-flow'
));

