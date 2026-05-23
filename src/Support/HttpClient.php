<?php

class HttpClient
{
    public function post($url, array $headers, $body, $timeout, $verifySsl = true)
    {
        if (function_exists('curl_init')) {
            return $this->postWithCurl($url, $headers, $body, $timeout, $verifySsl);
        }

        return $this->postWithStream($url, $headers, $body, $timeout, $verifySsl);
    }

    protected function postWithCurl($url, array $headers, $body, $timeout, $verifySsl)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
        curl_setopt($ch, CURLOPT_FORBID_REUSE, true);
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        if ($verifySsl) {
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        } else {
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        }

        $responseBody = curl_exec($ch);
        $error = curl_error($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return array(
            'success' => $responseBody !== false && $error === '',
            'status_code' => $status,
            'body' => $responseBody === false ? '' : $responseBody,
            'error' => $error
        );
    }

    protected function postWithStream($url, array $headers, $body, $timeout, $verifySsl)
    {
        $headerString = implode("\r\n", $headers);
        $context = stream_context_create(array(
            'http' => array(
                'method' => 'POST',
                'header' => $headerString,
                'content' => $body,
                'timeout' => $timeout,
                'ignore_errors' => true
            ),
            'ssl' => array(
                'verify_peer' => $verifySsl,
                'verify_peer_name' => $verifySsl
            )
        ));

        $responseBody = @file_get_contents($url, false, $context);
        $status = 0;
        if (isset($http_response_header) && is_array($http_response_header)) {
            foreach ($http_response_header as $headerLine) {
                if (preg_match('/^HTTP\/\d\.\d\s+(\d+)/', $headerLine, $match)) {
                    $status = (int) $match[1];
                    break;
                }
            }
        }

        return array(
            'success' => $responseBody !== false,
            'status_code' => $status,
            'body' => $responseBody === false ? '' : $responseBody,
            'error' => $responseBody === false ? 'Unable to contact PayPal.' : ''
        );
    }
}

