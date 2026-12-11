<?php

declare(strict_types=1);

require_once __DIR__ . '/src/SiswaRepository.php';

$repo = new SiswaRepository();

// Payload klasik SQL Injection untuk memaksa kondisi WHERE selalu bernilai TRUE
$payloadSerangan = "' OR '1'='1";

echo "Payload serangan: " . $payloadSerangan . PHP_EOL . PHP_EOL;

echo "[1] Hasil versi RENTAN (string concatenation + query langsung):" . PHP_EOL;
print_r($repo->cariRentanSqlInjection($payloadSerangan));

echo "[2] Hasil versi AMAN (PDO prepared statement + parameter terikat):" . PHP_EOL;
print_r($repo->cariAmanDenganPdo($payloadSerangan));
