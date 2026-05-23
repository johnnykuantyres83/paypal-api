<?php

require_once __DIR__ . '/../bootstrap.php';

$orderId = isset($_GET['order_id']) ? $_GET['order_id'] : (isset($_GET['invoice']) ? $_GET['invoice'] : '');

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment Cancelled</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: linear-gradient(180deg, #eff6ff 0%, #f8fafc 100%); color: #0f172a; }
        .wrap { max-width: 820px; margin: 0 auto; padding: 40px 20px; }
        .card { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 18px 50px rgba(15, 23, 42, .08); border: 1px solid #bfdbfe; }
        .badge { display: inline-block; padding: 8px 12px; border-radius: 999px; background: #dbeafe; color: #1d4ed8; font-size: 13px; }
        .actions { margin-top: 22px; display: flex; gap: 12px; flex-wrap: wrap; }
        a { color: #0f766e; text-decoration: none; font-weight: 700; }
        .note { line-height: 1.6; color: #475569; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="card">
        <span class="badge">Payment cancelled</span>
        <h1>The buyer cancelled the PayPal checkout</h1>
        <p class="note">The order was not completed. You can return to the sample checkout and try again with your sandbox account.</p>
        <p class="note">Order ID: <strong><?php echo htmlspecialchars($orderId !== '' ? $orderId : '-', ENT_QUOTES, 'UTF-8'); ?></strong></p>
        <div class="actions">
            <a href="index.php">Back to checkout</a>
            <?php if ($orderId !== ''): ?><a href="return.php?order_id=<?php echo urlencode($orderId); ?>">Open return page</a><?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>

