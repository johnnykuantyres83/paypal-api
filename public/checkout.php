<?php

require_once __DIR__ . '/../bootstrap.php';

$client = new PayPalClient();
$checkout = new PayPalCheckout($client);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$order = array(
    'name' => isset($_POST['name']) ? $_POST['name'] : '',
    'email' => isset($_POST['email']) ? $_POST['email'] : '',
    'phone' => isset($_POST['phone']) ? $_POST['phone'] : '',
    'item_name' => isset($_POST['item_name']) ? $_POST['item_name'] : '',
    'item_description' => isset($_POST['item_description']) ? $_POST['item_description'] : '',
    'quantity' => isset($_POST['quantity']) ? $_POST['quantity'] : 1,
    'item_total' => isset($_POST['item_total']) ? $_POST['item_total'] : 0,
    'extra_charges' => isset($_POST['extra_charges']) ? $_POST['extra_charges'] : 0,
    'final_amount' => isset($_POST['final_amount']) ? $_POST['final_amount'] : 0,
    'order_id' => isset($_POST['order_id']) ? $_POST['order_id'] : '',
    'address' => isset($_POST['address']) ? $_POST['address'] : '',
    'remark' => isset($_POST['remark']) ? $_POST['remark'] : '',
    'custom' => isset($_POST['custom']) ? $_POST['custom'] : ''
);

echo $checkout->renderAutoSubmit($order);

