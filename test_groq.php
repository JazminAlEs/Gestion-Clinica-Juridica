<?php

$data = [
    'description' => 'El beneficiario está en la cárcel de Soto del Real. Lleva 2 años cumplidos de una condena de 4 años. Quiere solicitar el tercer grado.'
];

$ch = curl_init('http://localhost:8000/api/case/analyze');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "=== CÓDIGO HTTP: {$httpCode} ===\n";

if ($error) {
    echo "=== ERROR: {$error} ===\n";
}

echo "\n=== RESPUESTA ===\n";
if ($response) {
    $decoded = json_decode($response, true);
    if ($decoded) {
        print_r($decoded);
    } else {
        echo "No es JSON válido:\n{$response}\n";
    }
} else {
    echo "(vacío)\n";
}
