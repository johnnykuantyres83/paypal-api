<?php

class PayPalClient
{
    protected $config;
    protected $logger;

    public function __construct(array $config = array(), Logger $logger = null)
    {
        $this->config = paypal_array_merge_recursive_distinct(paypal_load_config(), $config);
        $this->logger = $logger ? $logger : new Logger($this->config['logger_file']);
    }

    public function config($key = null, $default = null)
    {
        if ($key === null) {
            return $this->config;
        }

        return array_key_exists($key, $this->config) ? $this->config[$key] : $default;
    }

    public function getLogger()
    {
        return $this->logger;
    }

    public function endpoint()
    {
        return $this->config('endpoint');
    }

    public function ipnEndpoint()
    {
        return $this->config('ipn_endpoint');
    }

    public function normalizeMoney($amount)
    {
        return paypal_money($amount);
    }

    public function splitName($name)
    {
        $name = trim((string) $name);
        if ($name === '') {
            return array('', '');
        }

        $parts = preg_split('/\s+/', $name);
        $first = array_shift($parts);
        $last = trim(implode(' ', $parts));

        return array($first, $last);
    }

    public function normalizeOrder(array $order)
    {
        $name = isset($order['name']) ? paypal_safe_string($order['name']) : '';
        $email = isset($order['email']) ? filter_var($order['email'], FILTER_SANITIZE_EMAIL) : '';
        $phone = isset($order['phone']) ? paypal_safe_string($order['phone']) : '';
        $itemName = isset($order['item_name']) ? paypal_safe_string($order['item_name']) : 'Order Payment';
        $itemDescription = isset($order['item_description']) ? paypal_safe_string($order['item_description']) : '';
        $quantity = isset($order['quantity']) ? max(1, (int) $order['quantity']) : 1;
        $itemTotal = isset($order['item_total']) ? (float) $order['item_total'] : 0.0;
        $extraCharges = isset($order['extra_charges']) ? (float) $order['extra_charges'] : 0.0;
        $finalAmount = isset($order['final_amount']) ? (float) $order['final_amount'] : ($itemTotal + $extraCharges);
        $orderId = isset($order['order_id']) && $order['order_id'] !== '' ? paypal_safe_string($order['order_id']) : 'PP-' . date('Ymd-His') . '-' . mt_rand(1000, 9999);
        $currency = isset($order['currency']) && $order['currency'] !== '' ? strtoupper(preg_replace('/[^A-Z]/', '', $order['currency'])) : $this->config('currency');
        $address = isset($order['address']) ? paypal_safe_string($order['address']) : '';
        $remark = isset($order['remark']) ? paypal_safe_string($order['remark']) : '';
        $custom = isset($order['custom']) ? paypal_safe_string($order['custom']) : '';
        $custom = $custom !== '' ? $custom : $orderId;

        if ($finalAmount < 0) {
            $finalAmount = 0;
        }

        return array(
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'item_name' => $itemName,
            'item_description' => $itemDescription,
            'quantity' => $quantity,
            'item_total' => paypal_money($itemTotal),
            'extra_charges' => paypal_money($extraCharges),
            'final_amount' => paypal_money($finalAmount),
            'order_id' => $orderId,
            'currency' => $currency,
            'address' => $address,
            'remark' => $remark,
            'custom' => $custom
        );
    }

    public function buildCheckoutFields(array $order)
    {
        $order = $this->normalizeOrder($order);
        list($firstName, $lastName) = $this->splitName($order['name']);
        $fields = array(
            'business' => $this->config('merchant_email'),
            'cmd' => '_xclick',
            'rm' => '2',
            'charset' => 'UTF-8',
            'currency_code' => $order['currency'],
            'invoice' => $order['order_id'],
            'item_name' => $order['item_name'],
            'item_number' => $order['order_id'],
            'quantity' => $order['quantity'],
            'amount' => $order['final_amount'],
            'custom' => $order['custom'],
            'notify_url' => $this->config('notify_url'),
            'return' => $this->config('return_url'),
            'cancel_return' => $this->config('cancel_url'),
            'no_shipping' => $order['address'] === '' ? '1' : '0',
            'no_note' => '1',
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $order['email'],
            'address1' => $order['address'],
            'city' => '',
            'state' => '',
            'zip' => '',
            'country' => '',
            'night_phone_b' => $order['phone'],
            'on0' => 'Remark',
            'os0' => $order['remark']
        );

        if ($order['item_description'] !== '') {
            $fields['item_description'] = $order['item_description'];
        }

        return $fields;
    }

    public function saveOrderSnapshot(array $order)
    {
        $order = $this->normalizeOrder($order);
        $file = paypal_order_file($order['order_id']);
        $existing = paypal_read_json_file($file);

        $payload = $existing && is_array($existing) ? $existing : array();
        $payload = array_merge($payload, $order);
        $payload['updated_at'] = date('c');
        if (!isset($payload['created_at'])) {
            $payload['created_at'] = date('c');
        }

        paypal_write_json_file($file, $payload);

        return $payload;
    }

    public function getOrderSnapshot($orderId)
    {
        return paypal_read_json_file(paypal_order_file($orderId));
    }

    public function renderAutoSubmitForm(array $fields, $message = 'Redirecting to PayPal...')
    {
        $action = htmlspecialchars($this->endpoint(), ENT_QUOTES, 'UTF-8');
        $html = array();
        $html[] = '<!doctype html>';
        $html[] = '<html lang="en">';
        $html[] = '<head>';
        $html[] = '<meta charset="utf-8">';
        $html[] = '<meta name="viewport" content="width=device-width, initial-scale=1">';
        $html[] = '<title>PayPal Checkout</title>';
        $html[] = '<style>';
        $html[] = 'body{font-family:Arial,sans-serif;background:#0f172a;color:#e2e8f0;margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center}';
        $html[] = '.card{max-width:640px;width:92%;background:#111827;border:1px solid rgba(148,163,184,.2);border-radius:18px;padding:32px;box-shadow:0 30px 80px rgba(0,0,0,.35)}';
        $html[] = 'h1{margin:0 0 12px;font-size:28px}';
        $html[] = 'p{line-height:1.6;color:#cbd5e1}';
        $html[] = '.meta{font-size:13px;color:#94a3b8;margin-top:18px}';
        $html[] = '</style>';
        $html[] = '</head>';
        $html[] = '<body onload="document.getElementById(\'paypal-form\').submit();">';
        $html[] = '<div class="card">';
        $html[] = '<h1>Processing payment</h1>';
        $html[] = '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
        $html[] = '<p>The form is being submitted to PayPal automatically.</p>';
        $html[] = '<form id="paypal-form" method="post" action="' . $action . '">';

        foreach ($fields as $name => $value) {
            $html[] = '<input type="hidden" name="' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '" value="' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '">';
        }

        $html[] = '<noscript><p class="meta">JavaScript is disabled. Press the button below to continue.</p><button type="submit">Continue to PayPal</button></noscript>';
        $html[] = '</form>';
        $html[] = '<div class="meta">Endpoint: ' . htmlspecialchars($this->endpoint(), ENT_QUOTES, 'UTF-8') . '</div>';
        $html[] = '</div>';
        $html[] = '</body>';
        $html[] = '</html>';

        return implode("\n", $html);
    }
}

