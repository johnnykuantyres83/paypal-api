<?php

return array(
    'mode' => 'sandbox',
    'business_name' => 'Your Business Name',
    'merchant_email' => 'your-sandbox-business@example.com',
    'receiver_email' => 'your-sandbox-business@example.com',
    'currency' => 'MYR',
    'endpoint' => 'https://www.sandbox.paypal.com/cgi-bin/webscr',
    'ipn_endpoint' => 'https://ipnpb.sandbox.paypal.com/cgi-bin/webscr',
    'notify_url' => 'http://localhost/paypal-api/public/ipn.php',
    'return_url' => 'http://localhost/paypal-api/public/return.php',
    'cancel_url' => 'http://localhost/paypal-api/public/cancel.php',
    'success_url' => 'http://localhost/paypal-api/public/success.php',
    'failed_url' => 'http://localhost/paypal-api/public/failed.php',
    'button_label' => 'Pay with PayPal',
    'verify_ssl' => true,
    'timeout' => 30,
    'accept_payment_statuses' => array('Completed'),
    'cache_path' => __DIR__ . '/../cache',
    'log_dir' => __DIR__ . '/../logs'
);

