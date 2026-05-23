<?php

class PayPalIpnHandler
{
    protected $client;
    protected $httpClient;

    public function __construct(PayPalClient $client, HttpClient $httpClient = null)
    {
        $this->client = $client;
        $this->httpClient = $httpClient ? $httpClient : new HttpClient();
    }

    public function handle(array $ipnData = null)
    {
        $raw = null;
        if ($ipnData === null) {
            $raw = file_get_contents('php://input');
            $ipnData = $this->parseRawPost($raw);
        }

        $result = array(
            'success' => false,
            'verified' => false,
            'payment_status' => isset($ipnData['payment_status']) ? $ipnData['payment_status'] : null,
            'order_id' => $this->extractOrderId($ipnData),
            'transaction_id' => isset($ipnData['txn_id']) ? $ipnData['txn_id'] : null,
            'amount' => isset($ipnData['mc_gross']) ? $ipnData['mc_gross'] : null,
            'currency' => isset($ipnData['mc_currency']) ? $ipnData['mc_currency'] : null,
            'payer_email' => isset($ipnData['payer_email']) ? $ipnData['payer_email'] : null,
            'receiver_email' => isset($ipnData['receiver_email']) ? $ipnData['receiver_email'] : (isset($ipnData['business']) ? $ipnData['business'] : null),
            'errors' => array(),
            'raw' => $ipnData
        );

        if (empty($ipnData)) {
            $result['errors'][] = 'Empty IPN payload.';
            $this->client->getLogger()->error('ipn empty payload');
            return $result;
        }

        $verifyResponse = $this->verifyWithPayPal($ipnData);
        $result['verified'] = $verifyResponse['verified'];
        $result['success'] = $verifyResponse['verified'];

        if (!$verifyResponse['verified']) {
            $result['errors'][] = $verifyResponse['error'];
            $this->client->getLogger()->warning('ipn invalid', array(
                'order_id' => $result['order_id'],
                'error' => $verifyResponse['error']
            ));
            return $result;
        }

        $order = $this->loadOrderSnapshot($result['order_id']);
        $expectedCurrency = $order && isset($order['currency']) ? strtoupper($order['currency']) : $this->client->config('currency');
        $expectedAmount = $order && isset($order['final_amount']) ? paypal_money($order['final_amount']) : null;
        $expectedReceiver = $order && isset($order['receiver_email']) && $order['receiver_email'] !== '' ? $order['receiver_email'] : $this->client->config('receiver_email');
        $allowedStatuses = $this->client->config('accept_payment_statuses', array('Completed'));

        if ($result['receiver_email'] !== null && $expectedReceiver !== '' && strcasecmp($result['receiver_email'], $expectedReceiver) !== 0) {
            $result['errors'][] = 'Receiver email mismatch.';
        }

        if ($result['currency'] !== null && strtoupper($result['currency']) !== strtoupper($expectedCurrency)) {
            $result['errors'][] = 'Currency mismatch.';
        }

        if ($expectedAmount !== null && $result['amount'] !== null && paypal_money($result['amount']) !== $expectedAmount) {
            $result['errors'][] = 'Amount mismatch.';
        }

        if ($result['order_id'] === null || $result['order_id'] === '') {
            $result['errors'][] = 'Missing invoice/order ID.';
        }

        if (!in_array($result['payment_status'], $allowedStatuses)) {
            $result['errors'][] = 'Unaccepted payment status.';
        }

        if ($this->isReplay($result['transaction_id'], $result['order_id'], $ipnData)) {
            $result['errors'][] = 'Replay detected.';
        }

        $result['success'] = empty($result['errors']);
        $result['order'] = $order;

        $this->storeIpnResult($result);

        if ($result['success']) {
            $this->markReplay($result['transaction_id'], $result['order_id'], $ipnData);
            $this->client->getLogger()->info('ipn verified', array(
                'order_id' => $result['order_id'],
                'transaction_id' => $result['transaction_id'],
                'amount' => $result['amount'],
                'currency' => $result['currency']
            ));
        } else {
            $this->client->getLogger()->warning('ipn validation failed', array(
                'order_id' => $result['order_id'],
                'errors' => $result['errors']
            ));
        }

        return $result;
    }

    public function parseRawPost($raw)
    {
        $data = array();
        $pairs = explode('&', (string) $raw);
        foreach ($pairs as $pair) {
            if ($pair === '') {
                continue;
            }
            $parts = explode('=', $pair, 2);
            if (count($parts) === 2) {
                $data[urldecode($parts[0])] = urldecode($parts[1]);
            }
        }

        if (empty($data) && !empty($_POST)) {
            $data = $_POST;
        }

        return $data;
    }

    protected function verifyWithPayPal(array $ipnData)
    {
        $payload = 'cmd=_notify-validate';
        foreach ($ipnData as $key => $value) {
            $payload .= '&' . urlencode($key) . '=' . urlencode($value);
        }

        $response = $this->httpClient->post(
            $this->client->ipnEndpoint(),
            array(
                'Connection: Close',
                'Content-Type: application/x-www-form-urlencoded',
                'User-Agent: paypal-php-ipn'
            ),
            $payload,
            $this->client->config('timeout', 30),
            $this->client->config('verify_ssl', true)
        );

        if (!$response['success']) {
            return array(
                'verified' => false,
                'error' => $response['error'] !== '' ? $response['error'] : 'Unable to contact PayPal.'
            );
        }

        $body = trim($response['body']);
        if (strcasecmp($body, 'VERIFIED') === 0) {
            return array(
                'verified' => true,
                'error' => ''
            );
        }

        return array(
            'verified' => false,
            'error' => 'PayPal returned ' . $body
        );
    }

    protected function extractOrderId(array $ipnData)
    {
        if (!empty($ipnData['invoice'])) {
            return (string) $ipnData['invoice'];
        }

        if (!empty($ipnData['item_number'])) {
            return (string) $ipnData['item_number'];
        }

        if (!empty($ipnData['custom'])) {
            return (string) $ipnData['custom'];
        }

        return '';
    }

    protected function loadOrderSnapshot($orderId)
    {
        if ($orderId === '') {
            return null;
        }

        return paypal_read_json_file(paypal_order_file($orderId));
    }

    protected function storeIpnResult(array $result)
    {
        if ($result['order_id'] === '') {
            return;
        }

        $file = paypal_order_file($result['order_id']);
        $order = paypal_read_json_file($file);
        if (!is_array($order)) {
            $order = array();
        }

        $order['ipn'] = $result;
        $order['payment_state'] = $result['success'] ? 'verified' : 'failed';
        $order['ipn_updated_at'] = date('c');
        paypal_write_json_file($file, $order);
    }

    protected function replayKey($transactionId, $orderId, array $ipnData)
    {
        if ($transactionId !== null && $transactionId !== '') {
            return 'txn-' . $transactionId;
        }

        if ($orderId !== '') {
            return 'order-' . $orderId . '-' . sha1(json_encode($ipnData));
        }

        return sha1(json_encode($ipnData));
    }

    protected function isReplay($transactionId, $orderId, array $ipnData)
    {
        $file = paypal_replay_file($this->replayKey($transactionId, $orderId, $ipnData));
        return is_file($file);
    }

    protected function markReplay($transactionId, $orderId, array $ipnData)
    {
        $file = paypal_replay_file($this->replayKey($transactionId, $orderId, $ipnData));
        $dir = dirname($file);
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }

        @file_put_contents($file, date('c'));
    }
}

