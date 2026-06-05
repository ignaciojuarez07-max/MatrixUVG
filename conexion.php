<?php

$host = 'aws-1-us-east-2.pooler.supabase.com';
$port = '6543';
$dbname = 'postgres';
$username = 'postgres.ugnfxxicsirbhgnrvxfw';
$password = 'Calculo2026';

try {
    $pdo = new PDO(
        "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Conexión exitosa a Supabase";

} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>