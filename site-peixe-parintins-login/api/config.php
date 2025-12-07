<?php
// api/config.php
$host = "localhost";
$db   = "peixes_parintins";
$user = "root"; // ajuste se necessário
$pass = "";     // ajuste se necessário

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo "Falha na conexão: " . $e->getMessage();
    exit;
}
