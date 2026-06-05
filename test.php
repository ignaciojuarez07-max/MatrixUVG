<?php
// 1. Pon tu llave aquí
$apiKey = 'AQ.Ab8RN6LPvH68jzZQ59GX-54ymvSOJALn4mQL3SO8vfzqXMm6dA'; 

$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;
$data = ["contents" => [["parts" => [["text" => "Hola, responde solo con la palabra: Conectado"]]]]];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
// Apagamos la verificación SSL estricta para pruebas locales
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 

$response = curl_exec($ch);

if(curl_errno($ch)){
    echo "<h1>❌ Error del Servidor PHP:</h1>";
    echo "<p>" . curl_error($ch) . "</p>";
} else {
    echo "<h1>📡 Respuesta cruda de Google:</h1>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
}
curl_close($ch);
?>