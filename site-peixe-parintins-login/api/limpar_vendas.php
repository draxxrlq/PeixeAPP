<?php
// api/limpar_vendas.php
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");

require_once "config.php";

$sql = "TRUNCATE TABLE vendas_peixe";
$pdo->exec($sql);

echo json_encode(["ok" => true]);
