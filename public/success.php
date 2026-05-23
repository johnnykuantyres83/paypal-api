<?php

require_once __DIR__ . '/../bootstrap.php';

$orderId = isset($_GET['order_id']) ? $_GET['order_id'] : (isset($_GET['invoice']) ? $_GET['invoice'] : '');
$order = $orderId !== '' ? paypal_read_json_file(paypal_order_file($orderId)) : null;
$ipn = ($order && isset($order['ipn'])) ? $order['ipn'] : null;

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment Success</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: linear-gradient(180deg, #ecfdf5 0%, #f8fafc 100%); color: #0f172a; }
        .wrap { max-width: 980px; margin: 0 auto; padding: 40px 20px; }
        .card { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 18px 50px rgba(15, 23, 42, .08); border: 1px solid #d1fae5; }
        .badge { display: inline-block; padding: 8px 12px; border-radius: 999px; background: #dcfce7; color: #166534; font-size: 13px; }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-top: 20px; }
        .item { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px; }
        .label { color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: .06em; }
        .value { margin-top: 6px; font-size: 16px; word-break: break-word; }
        .note { line-height: 1.6; color: #475569; }
        .actions { margin-top: 22px; display: flex; gap: 12px; flex-wrap: wrap; }
        a { color: #0f766e; text-decoration: none; font-weight: 700; }
        @media (max-width: 760px) { .grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="wrap">
    <div class="card">
        <span class="badge">Payment success</span>
        <h1>Payment captured successfully</h1>
        <p class="note">Use this page as the post-payment confirmation screen. The IPN result below is the trust signal, not the browser return alone.</p>
        <div class="grid">
            <div class="item"><div class="label">Order ID</div><div class="value"><?php echo htmlspecialchars($orderId !== '' ? $orderId : '-', ENT_QUOTES, 'UTF-8'); ?></div></div>
            <div class="item"><div class="label">Transaction ID</div><div class="value"><?php echo htmlspecialchars($ipn && isset($ipn['transaction_id']) ? $ipn['transaction_id'] : '-', ENT_QUOTES, 'UTF-8'); ?></div></div>
            <div class="item"><div class="label">Amount</div><div class="value"><?php echo htmlspecialchars($order && isset($order['final_amount']) ? $order['final_amount'] : ($ipn && isset($ipn['amount']) ? $ipn['amount'] : '-'), ENT_QUOTES, 'UTF-8'); ?></div></div>
            <div class="item"><div class="label">Currency</div><div class="value"><?php echo htmlspecialchars($order && isset($order['currency']) ? $order['currency'] : ($ipn && isset($ipn['currency']) ? $ipn['currency'] : '-'), ENT_QUOTES, 'UTF-8'); ?></div></div>
            <div class="item"><div class="label">Customer Name</div><div class="value"><?php echo htmlspecialchars($order && isset($order['name']) ? $order['name'] : '-', ENT_QUOTES, 'UTF-8'); ?></div></div>
            <div class="item"><div class="label">Payment Status</div><div class="value"><?php echo htmlspecialchars($ipn && isset($ipn['payment_status']) ? $ipn['payment_status'] : 'Pending', ENT_QUOTES, 'UTF-8'); ?></div></div>
        </div>
        <?php if ($ipn && isset($ipn['errors']) && !empty($ipn['errors'])): ?>
            <p class="note"><strong>IPN issues:</strong> <?php echo htmlspecialchars(implode('; ', $ipn['errors']), ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
        <div class="actions">
            <a href="index.php">Back to checkout</a>
            <?php if ($orderId !== ''): ?><a href="return.php?order_id=<?php echo urlencode($orderId); ?>">Open return page</a><?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>

