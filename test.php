<?php

require_once 'Client/client.php';

$client = new RandomApiClient('http://localhost:8000');

// Генерируем число
$result = $client->random();
echo "Сгенерировано: \n";
print_r($result);

// Получаем по ID
if (isset($result['id'])) {
    $number = $client->get($result['id']);
    echo "Получено по ID: \n";
    print_r($number);
}