<?php

require_once __DIR__ . '/../bootstrap.php';

$config = paypal_load_config();
$prefill = array(
    'name' => isset($_GET['name']) ? $_GET['name'] : 'Aina Rahman',
    'email' => isset($_GET['email']) ? $_GET['email'] : 'buyer@example.com',
    'phone' => isset($_GET['phone']) ? $_GET['phone'] : '+60 12-345 6789',
    'item_name' => isset($_GET['item_name']) ? $_GET['item_name'] : 'Sample Product',
    'item_description' => isset($_GET['item_description']) ? $_GET['item_description'] : 'Demo checkout item for PayPal sandbox testing.',
    'quantity' => isset($_GET['quantity']) ? $_GET['quantity'] : '1',
    'item_total' => isset($_GET['item_total']) ? $_GET['item_total'] : '25.00',
    'extra_charges' => isset($_GET['extra_charges']) ? $_GET['extra_charges'] : '0.00',
    'final_amount' => isset($_GET['final_amount']) ? $_GET['final_amount'] : '25.00',
    'order_id' => isset($_GET['order_id']) ? $_GET['order_id'] : 'ORDER-' . date('Ymd-His'),
    'address' => isset($_GET['address']) ? $_GET['address'] : '',
    'remark' => isset($_GET['remark']) ? $_GET['remark'] : 'First sandbox test',
    'custom' => isset($_GET['custom']) ? $_GET['custom'] : ''
);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PayPal PHP Demo</title>
    <style>
        :root {
            --bg: #0b1020;
            --panel: rgba(15, 23, 42, 0.88);
            --panel-border: rgba(148, 163, 184, 0.18);
            --text: #e2e8f0;
            --muted: #94a3b8;
            --accent: #f59e0b;
            --accent-2: #22c55e;
            --input: #111827;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(245, 158, 11, 0.20), transparent 30%),
                radial-gradient(circle at top right, rgba(34, 197, 94, 0.12), transparent 28%),
                linear-gradient(180deg, #030712 0%, var(--bg) 100%);
            min-height: 100vh;
        }
        .wrap {
            max-width: 1100px;
            margin: 0 auto;
            padding: 48px 20px 72px;
        }
        .hero {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 28px;
            align-items: start;
        }
        .card {
            background: var(--panel);
            border: 1px solid var(--panel-border);
            border-radius: 22px;
            backdrop-filter: blur(12px);
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.35);
        }
        .hero-copy {
            padding: 36px;
        }
        .eyebrow {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(245, 158, 11, 0.12);
            color: #fbbf24;
            font-size: 12px;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        h1 {
            margin: 18px 0 14px;
            font-size: clamp(34px, 5vw, 58px);
            line-height: 1.02;
        }
        .lead {
            font-size: 18px;
            line-height: 1.7;
            color: #cbd5e1;
            max-width: 62ch;
        }
        .meta {
            margin-top: 26px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        .pill {
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(148, 163, 184, 0.10);
            color: #dbeafe;
            font-size: 13px;
        }
        .form-card {
            padding: 28px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
        .field { display: flex; flex-direction: column; gap: 8px; }
        .field.full { grid-column: 1 / -1; }
        label {
            font-size: 13px;
            color: #cbd5e1;
        }
        input, textarea, select {
            width: 100%;
            border-radius: 14px;
            border: 1px solid rgba(148, 163, 184, 0.22);
            background: var(--input);
            color: var(--text);
            padding: 13px 14px;
            font: inherit;
        }
        textarea { min-height: 96px; resize: vertical; }
        .actions {
            margin-top: 20px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }
        .button {
            appearance: none;
            border: 0;
            border-radius: 14px;
            padding: 14px 18px;
            font-weight: 700;
            cursor: pointer;
            background: linear-gradient(135deg, #f59e0b, #f97316);
            color: #111827;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .button.secondary {
            background: rgba(148, 163, 184, 0.14);
            color: var(--text);
            border: 1px solid rgba(148, 163, 184, 0.22);
        }
        .note {
            margin-top: 18px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }
        .preview {
            margin-top: 14px;
            padding: 16px;
            border-radius: 16px;
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(148, 163, 184, 0.15);
            color: #dbeafe;
        }
        code {
            background: rgba(148, 163, 184, 0.14);
            padding: 2px 6px;
            border-radius: 6px;
        }
        @media (max-width: 900px) {
            .hero { grid-template-columns: 1fr; }
            .grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="wrap">
    <div class="hero">
        <section class="card hero-copy">
            <span class="eyebrow">PayPal PHP 5.6 demo</span>
            <h1>Legacy PayPal flow rebuilt as a clean standalone repo.</h1>
            <p class="lead">
                This sample mirrors the old <code>payment-process-new.php</code> flow with a modernized structure:
                checkout form generation, auto-submit redirect, IPN validation, local logging, and order snapshot caching
                for demo testing without a database.
            </p>
            <div class="meta">
                <div class="pill">Sandbox endpoint by default</div>
                <div class="pill">IPN validation enabled</div>
                <div class="pill">No Composer required</div>
                <div class="pill">PHP 5.6 compatible</div>
            </div>
            <div class="preview">
                <strong>Tip:</strong> Place your sandbox business email in <code>config/paypal.local.php</code>, then submit the form on the right.
            </div>
        </section>

        <section class="card form-card">
            <form method="post" action="checkout.php" id="demo-form">
                <div class="grid">
                    <div class="field">
                        <label for="name">Name</label>
                        <input id="name" name="name" value="<?php echo htmlspecialchars($prefill['name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" value="<?php echo htmlspecialchars($prefill['email'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="field">
                        <label for="phone">Phone</label>
                        <input id="phone" name="phone" value="<?php echo htmlspecialchars($prefill['phone'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="field">
                        <label for="order_id">Order ID</label>
                        <input id="order_id" name="order_id" value="<?php echo htmlspecialchars($prefill['order_id'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="field full">
                        <label for="item_name">Item / Product Name</label>
                        <input id="item_name" name="item_name" value="<?php echo htmlspecialchars($prefill['item_name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="field full">
                        <label for="item_description">Item Description</label>
                        <textarea id="item_description" name="item_description"><?php echo htmlspecialchars($prefill['item_description'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>
                    <div class="field">
                        <label for="quantity">Quantity</label>
                        <input id="quantity" name="quantity" type="number" min="1" step="1" value="<?php echo htmlspecialchars($prefill['quantity'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="field">
                        <label for="item_total">Item Total</label>
                        <input id="item_total" name="item_total" type="number" min="0" step="0.01" value="<?php echo htmlspecialchars($prefill['item_total'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="field">
                        <label for="extra_charges">Extra Charges</label>
                        <input id="extra_charges" name="extra_charges" type="number" min="0" step="0.01" value="<?php echo htmlspecialchars($prefill['extra_charges'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="field">
                        <label for="final_amount">Final Amount</label>
                        <input id="final_amount" name="final_amount" type="number" min="0" step="0.01" value="<?php echo htmlspecialchars($prefill['final_amount'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="field full">
                        <label for="address">Address</label>
                        <input id="address" name="address" value="<?php echo htmlspecialchars($prefill['address'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="field full">
                        <label for="remark">Remark</label>
                        <textarea id="remark" name="remark"><?php echo htmlspecialchars($prefill['remark'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>
                    <div class="field full">
                        <label for="custom">Custom Parameter</label>
                        <input id="custom" name="custom" value="<?php echo htmlspecialchars($prefill['custom'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                </div>
                <div class="actions">
                    <button class="button" type="submit"><?php echo htmlspecialchars($config['button_label'], ENT_QUOTES, 'UTF-8'); ?></button>
                    <a class="button secondary" href="success.php?order_id=<?php echo urlencode($prefill['order_id']); ?>">Open success page</a>
                </div>
                <p class="note">
                    The demo stores a local order snapshot in <code>cache/orders</code> so the IPN page can validate invoice, amount, currency, and receiver email without using a database.
                </p>
            </form>
        </section>
    </div>
</div>
<script>
(function () {
    var itemTotal = document.getElementById('item_total');
    var extraCharges = document.getElementById('extra_charges');
    var finalAmount = document.getElementById('final_amount');
    function updateFinalAmount() {
        var total = parseFloat(itemTotal.value || '0') || 0;
        var extra = parseFloat(extraCharges.value || '0') || 0;
        finalAmount.value = (total + extra).toFixed(2);
    }
    itemTotal.addEventListener('input', updateFinalAmount);
    extraCharges.addEventListener('input', updateFinalAmount);
})();
</script>
</body>
</html>
