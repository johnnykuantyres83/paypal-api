<?php

class PayPalResponse
{
    protected $data = array();

    public function __construct(array $data = array())
    {
        $this->data = $data;
    }

    public function get($key, $default = null)
    {
        return array_key_exists($key, $this->data) ? $this->data[$key] : $default;
    }

    public function set($key, $value)
    {
        $this->data[$key] = $value;

        return $this;
    }

    public function toArray()
    {
        return $this->data;
    }

    public function isSuccess()
    {
        return !empty($this->data['success']);
    }
}

