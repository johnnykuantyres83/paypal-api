<?php

require_once __DIR__ . '/../bootstrap.php';

$client = new PayPalClient();
$handler = new PayPalIpnHandler($client);
$result = $handler->handle();

header('Content-Type: application/json; charset=UTF-8');
http_response_code($result['success'] ? 200 : 400);
echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

