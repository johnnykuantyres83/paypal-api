<?php

require_once __DIR__ . '/../bootstrap.php';

$orderId = isset($_GET['order_id']) ? $_GET['order_id'] : (isset($_GET['invoice']) ? $_GET['invoice'] : '');
$status = isset($_GET['status']) ? $_GET['status'] : (isset($_GET['st']) ? $_GET['st'] : '');
$error = isset($_GET['error']) ? $_GET['error'] : '';

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment Failed</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: linear-gradient(180deg, #fff1f2 0%, #f8fafc 100%); color: #0f172a; }
        .wrap { max-width: 920px; margin: 0 auto; padding: 40px 20px; }
        .card { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 18px 50px rgba(15, 23, 42, .08); border: 1px solid #fecdd3; }
        .badge { display: inline-block; padding: 8px 12px; border-radius: 999px; background: #ffe4e6; color: #be123c; font-size: 13px; }
        .item { margin-top: 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px; }
        .label { color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: .06em; }
        .value { margin-top: 6px; font-size: 16px; word-break: break-word; }
        .actions { margin-top: 22px; display: flex; gap: 12px; flex-wrap: wrap; }
        a { color: #0f766e; text-decoration: none; font-weight: 700; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="card">
        <span class="badge">Payment failed</span>
        <h1>Payment could not be completed</h1>
        <div class="item"><div class="label">Order ID</div><div class="value"><?php echo htmlspecialchars($orderId !== '' ? $orderId : '-', ENT_QUOTES, 'UTF-8'); ?></div></div>
        <div class="item"><div class="label">Status Code</div><div class="value"><?php echo htmlspecialchars($status !== '' ? $status : '-', ENT_QUOTES, 'UTF-8'); ?></div></div>
        <div class="item"><div class="label">Error Details</div><div class="value"><?php echo htmlspecialchars($error !== '' ? $error : 'No additional details were provided.', ENT_QUOTES, 'UTF-8'); ?></div></div>
        <div class="actions">
            <a href="index.php">Return to checkout</a>
            <?php if ($orderId !== ''): ?><a href="success.php?order_id=<?php echo urlencode($orderId); ?>">Open success page</a><?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>

