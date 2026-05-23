<?php

require_once __DIR__ . '/../bootstrap.php';

$orderId = isset($_GET['invoice']) ? $_GET['invoice'] : (isset($_GET['order_id']) ? $_GET['order_id'] : '');
$paymentStatus = isset($_GET['st']) ? $_GET['st'] : (isset($_GET['payment_status']) ? $_GET['payment_status'] : '');
$txnId = isset($_GET['tx']) ? $_GET['tx'] : (isset($_GET['txn_id']) ? $_GET['txn_id'] : '');
$amount = isset($_GET['amt']) ? $_GET['amt'] : '';
$currency = isset($_GET['cc']) ? $_GET['cc'] : '';

$order = $orderId !== '' ? paypal_read_json_file(paypal_order_file($orderId)) : null;
$ipn = ($order && isset($order['ipn'])) ? $order['ipn'] : null;

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PayPal Return</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f8fafc; color: #0f172a; }
        .wrap { max-width: 920px; margin: 0 auto; padding: 40px 20px; }
        .card { background: white; border-radius: 18px; padding: 28px; box-shadow: 0 18px 50px rgba(15, 23, 42, .08); }
        .status { display: inline-block; padding: 8px 12px; border-radius: 999px; background: #dbeafe; color: #1d4ed8; font-size: 13px; }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-top: 20px; }
        .item { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px; }
        .label { color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: .06em; }
        .value { margin-top: 6px; font-size: 16px; word-break: break-word; }
        .actions { margin-top: 24px; display: flex; gap: 12px; flex-wrap: wrap; }
        a { color: #0f766e; text-decoration: none; font-weight: 700; }
        .note { margin-top: 18px; color: #475569; line-height: 1.6; }
        @media (max-width: 760px) { .grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="wrap">
    <div class="card">
        <span class="status">PayPal return page</span>
        <h1>Buyer returned from PayPal</h1>
        <p class="note">
            This page shows the browser return state. Final confirmation should still depend on a verified IPN from <code>public/ipn.php</code>.
        </p>
        <div class="grid">
            <div class="item"><div class="label">Order ID</div><div class="value"><?php echo htmlspecialchars($orderId !== '' ? $orderId : '-', ENT_QUOTES, 'UTF-8'); ?></div></div>
            <div class="item"><div class="label">Payment Status</div><div class="value"><?php echo htmlspecialchars($paymentStatus !== '' ? $paymentStatus : '-', ENT_QUOTES, 'UTF-8'); ?></div></div>
            <div class="item"><div class="label">Transaction ID</div><div class="value"><?php echo htmlspecialchars($txnId !== '' ? $txnId : '-', ENT_QUOTES, 'UTF-8'); ?></div></div>
            <div class="item"><div class="label">Amount</div><div class="value"><?php echo htmlspecialchars($amount !== '' ? $amount : '-', ENT_QUOTES, 'UTF-8'); ?> <?php echo htmlspecialchars($currency, ENT_QUOTES, 'UTF-8'); ?></div></div>
            <div class="item"><div class="label">Customer Name</div><div class="value"><?php echo htmlspecialchars($order && isset($order['name']) ? $order['name'] : '-', ENT_QUOTES, 'UTF-8'); ?></div></div>
            <div class="item"><div class="label">IPN State</div><div class="value"><?php echo htmlspecialchars($ipn && isset($ipn['success']) ? ($ipn['success'] ? 'Verified' : 'Failed') : 'Pending', ENT_QUOTES, 'UTF-8'); ?></div></div>
        </div>
        <div class="actions">
            <a href="success.php?order_id=<?php echo urlencode($orderId); ?>">Open success page</a>
            <a href="cancel.php?order_id=<?php echo urlencode($orderId); ?>">Open cancel page</a>
            <a href="index.php">Back to checkout</a>
        </div>
    </div>
</div>
</body>
</html>

