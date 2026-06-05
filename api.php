<?php
session_start();
header('Content-Type: application/json');
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); 
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// 1. TU LLAVE MAESTRA AQUÍ
$apiKey = 'AQ.Ab8RN6LPvH68jzZQ59GX-54ymvSOJALn4mQL3SO8vfzqXMm6dA'; 

$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;

// 2. RECIBIR DATOS
$input = json_decode(file_get_contents('php://input'), true);
$ecuacionTexto = $input['ecuacion'] ?? '';
$imagenBase64 = $input['imagen'] ?? '';
$modo = $input['modo'] ?? 'detallado'; // Recibimos el modo elegido por el usuario

// 3. INSTRUCCIONES DINÁMICAS
if ($modo === 'directo') {
    $instruccion = "Resuelve la derivada paso a paso. MUESTRA SOLO LAS ECUACIONES MATEMÁTICAS de cada paso (Ej: Paso 1: ..., Paso 2: ...). NO incluyas párrafos explicativos. SEPARA CADA PASO CON UN DOBLE SALTO DE LÍNEA ESTRUCTURADO.";
} else {
    $instruccion = "Eres un tutor experto en cálculo. Resuelve la derivada paso a paso explicando las reglas elementales. SEPARA CADA PASO CON UN DOBLE SALTO DE LÍNEA PARA QUE NO SE VEA AMONTONADO.";
}

if (!empty($imagenBase64)) {
    $instruccion .= " Extrae la ecuación de la imagen adjunta y resuélvela.";
} else {
    $instruccion .= " La ecuación es: " . $ecuacionTexto;
}

$parts = [["text" => $instruccion]];

if (!empty($imagenBase64)) {
    $parts[] = [
        "inline_data" => [
            "mime_type" => "image/jpeg",
            "data" => $imagenBase64
        ]
    ];
}

$data = ["contents" => [["parts" => $parts]]];

// 4. LLAMADA A LA API
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 

$response = curl_exec($ch);

if(curl_errno($ch)){
    echo json_encode(['error' => curl_error($ch)]);
} else {
    // NUEVO: Guardar en el historial si el usuario inició sesión
    $responseData = json_decode($response, true);
    if (isset($responseData['candidates'][0]['content']['parts'][0]['text']) && isset($_SESSION['usuario_id'])) {
        $resultadoIA = $responseData['candidates'][0]['content']['parts'][0]['text'];
        $eqGuardar = !empty($ecuacionTexto) ? $ecuacionTexto : "Ecuación escaneada por imagen";
        
        try {
            require_once 'conexion.php';
            $stmt = $pdo->prepare("INSERT INTO historial (usuario_id, ecuacion, resultado) VALUES (:uid, :eq, :res)");
            $stmt->execute(['uid' => $_SESSION['usuario_id'], 'eq' => $eqGuardar, 'res' => $resultadoIA]);
        } catch (Exception $e) {
            // Ignoramos el error en pantalla para no arruinar el JSON que recibe el frontend
        }
    }
    
    echo $response; // Devolvemos la respuesta a la calculadora
}
curl_close($ch);
?>