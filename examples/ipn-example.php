<?php

require_once __DIR__ . '/../bootstrap.php';

$client = new PayPalClient();
$handler = new PayPalIpnHandler($client);

header('Content-Type: application/json; charset=UTF-8');

echo json_encode(array(
    'message' => 'This endpoint is a runnable example shell for the IPN handler.',
    'usage' => 'Post real IPN data to public/ipn.php. The handler will validate the message with PayPal and return a structured response.',
    'sample_fields' => array(
        'invoice' => 'ORDER-20260523-001',
        'payment_status' => 'Completed',
        'mc_gross' => '17.50',
        'mc_currency' => 'MYR',
        'txn_id' => 'PAYPAL_TXN_ID',
        'payer_email' => 'buyer@example.com'
    ),
    'handler_class' => get_class($handler)
), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

