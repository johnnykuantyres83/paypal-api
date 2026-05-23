<?php

if (!defined('PAYPAL_ROOT')) {
    define('PAYPAL_ROOT', __DIR__);
}

if (!function_exists('paypal_array_merge_recursive_distinct')) {
    function paypal_array_merge_recursive_distinct(array $base, array $override)
    {
        foreach ($override as $key => $value) {
            if (is_array($value) && isset($base[$key]) && is_array($base[$key])) {
                $base[$key] = paypal_array_merge_recursive_distinct($base[$key], $value);
            } else {
                $base[$key] = $value;
            }
        }

        return $base;
    }
}

if (!function_exists('paypal_load_config')) {
    function paypal_load_config()
    {
        static $config = null;

        if ($config !== null) {
            return $config;
        }

        $defaultConfigFile = PAYPAL_ROOT . '/config/paypal.php';
        $config = array();

        if (is_file($defaultConfigFile)) {
            $loaded = include $defaultConfigFile;
            if (is_array($loaded)) {
                $config = $loaded;
            }
        }

        $localConfigFile = PAYPAL_ROOT . '/config/paypal.local.php';
        if (is_file($localConfigFile)) {
            $loaded = include $localConfigFile;
            if (is_array($loaded)) {
                $config = paypal_array_merge_recursive_distinct($config, $loaded);
            }
        }

        $config['root_path'] = PAYPAL_ROOT;
        $config['public_path'] = PAYPAL_ROOT . '/public';
        $config['cache_path'] = isset($config['cache_path']) ? $config['cache_path'] : PAYPAL_ROOT . '/cache';
        $config['log_dir'] = isset($config['log_dir']) ? $config['log_dir'] : PAYPAL_ROOT . '/logs';

        $config['currency'] = isset($config['currency']) ? strtoupper($config['currency']) : 'MYR';
        $config['mode'] = isset($config['mode']) ? $config['mode'] : 'sandbox';
        $config['endpoint'] = isset($config['endpoint']) ? $config['endpoint'] : 'https://www.sandbox.paypal.com/cgi-bin/webscr';
        $config['ipn_endpoint'] = isset($config['ipn_endpoint']) ? $config['ipn_endpoint'] : 'https://ipnpb.sandbox.paypal.com/cgi-bin/webscr';
        $config['merchant_email'] = isset($config['merchant_email']) ? $config['merchant_email'] : '';
        $config['receiver_email'] = isset($config['receiver_email']) ? $config['receiver_email'] : $config['merchant_email'];
        $config['notify_url'] = isset($config['notify_url']) ? $config['notify_url'] : 'http://localhost/paypal-api/public/ipn.php';
        $config['return_url'] = isset($config['return_url']) ? $config['return_url'] : 'http://localhost/paypal-api/public/return.php';
        $config['cancel_url'] = isset($config['cancel_url']) ? $config['cancel_url'] : 'http://localhost/paypal-api/public/cancel.php';
        $config['success_url'] = isset($config['success_url']) ? $config['success_url'] : 'http://localhost/paypal-api/public/success.php';
        $config['failed_url'] = isset($config['failed_url']) ? $config['failed_url'] : 'http://localhost/paypal-api/public/failed.php';
        $config['button_label'] = isset($config['button_label']) ? $config['button_label'] : 'Pay with PayPal';
        $config['business_name'] = isset($config['business_name']) ? $config['business_name'] : 'PayPal Demo';
        $config['verify_ssl'] = isset($config['verify_ssl']) ? (bool) $config['verify_ssl'] : true;
        $config['timeout'] = isset($config['timeout']) ? (int) $config['timeout'] : 30;
        $config['accept_payment_statuses'] = isset($config['accept_payment_statuses']) && is_array($config['accept_payment_statuses'])
            ? $config['accept_payment_statuses']
            : array('Completed');

        $config['cache_orders_path'] = isset($config['cache_orders_path']) ? $config['cache_orders_path'] : $config['cache_path'] . '/orders';
        $config['cache_replay_path'] = isset($config['cache_replay_path']) ? $config['cache_replay_path'] : $config['cache_path'] . '/replay';
        $config['daily_log_filename'] = isset($config['daily_log_filename']) ? $config['daily_log_filename'] : 'paypal-' . date('Y-m-d') . '.log';

        $config['currency'] = preg_replace('/[^A-Z]/', '', $config['currency']);
        if ($config['currency'] === '') {
            $config['currency'] = 'MYR';
        }

        foreach (array($config['cache_path'], $config['log_dir'], $config['cache_orders_path'], $config['cache_replay_path']) as $path) {
            if (!is_dir($path)) {
                @mkdir($path, 0777, true);
            }
        }

        $config['logger_file'] = $config['log_dir'] . '/' . $config['daily_log_filename'];

        return $config;
    }
}

if (!function_exists('paypal_path')) {
    function paypal_path($relative)
    {
        return rtrim(PAYPAL_ROOT, '\\/') . '/' . ltrim($relative, '\\/');
    }
}

if (!function_exists('paypal_order_file')) {
    function paypal_order_file($orderId)
    {
        $clean = preg_replace('/[^A-Za-z0-9._-]/', '_', (string) $orderId);
        return paypal_load_config()['cache_orders_path'] . '/' . $clean . '.json';
    }
}

if (!function_exists('paypal_replay_file')) {
    function paypal_replay_file($token)
    {
        $clean = preg_replace('/[^A-Za-z0-9._-]/', '_', (string) $token);
        return paypal_load_config()['cache_replay_path'] . '/' . $clean . '.txt';
    }
}

if (!function_exists('paypal_read_json_file')) {
    function paypal_read_json_file($file)
    {
        if (!is_file($file)) {
            return null;
        }

        $json = file_get_contents($file);
        if ($json === false || $json === '') {
            return null;
        }

        $decoded = json_decode($json, true);
        if (!is_array($decoded)) {
            return null;
        }

        return $decoded;
    }
}

if (!function_exists('paypal_write_json_file')) {
    function paypal_write_json_file($file, array $data)
    {
        $dir = dirname($file);
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }

        return (bool) file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }
}

if (!function_exists('paypal_safe_string')) {
    function paypal_safe_string($value)
    {
        return trim(preg_replace('/[^\P{C}\n\r\t]+/u', '', (string) $value));
    }
}

if (!function_exists('paypal_money')) {
    function paypal_money($amount)
    {
        return number_format((float) $amount, 2, '.', '');
    }
}

if (!function_exists('paypal_base_url')) {
    function paypal_base_url()
    {
        $scheme = 'http';
        if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
            $scheme = 'https';
        }

        $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
        $script = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '/paypal-api/public/index.php';
        $base = rtrim(dirname(dirname($script)), '/\\');

        return $scheme . '://' . $host . ($base ? $base : '');
    }
}

spl_autoload_register(function ($class) {
    $paths = array(
        PAYPAL_ROOT . '/src/' . $class . '.php',
        PAYPAL_ROOT . '/src/Support/' . $class . '.php'
    );

    foreach ($paths as $path) {
        if (is_file($path)) {
            require_once $path;
            return;
        }
    }
});

