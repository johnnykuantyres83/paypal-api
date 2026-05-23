<?php

class PayPalCheckout
{
    protected $client;

    public function __construct(PayPalClient $client)
    {
        $this->client = $client;
    }

    public function prepareOrder(array $input)
    {
        $order = $this->client->normalizeOrder($input);
        return $this->client->saveOrderSnapshot($order);
    }

    public function createPaymentFields(array $order)
    {
        return $this->client->buildCheckoutFields($order);
    }

    public function renderAutoSubmit(array $order)
    {
        $order = $this->prepareOrder($order);
        $fields = $this->createPaymentFields($order);

        $this->client->getLogger()->info('checkout submitted', array(
            'order_id' => $order['order_id'],
            'amount' => $order['final_amount'],
            'currency' => $order['currency']
        ));

        return $this->client->renderAutoSubmitForm($fields, 'Redirecting to PayPal...');
    }
}

