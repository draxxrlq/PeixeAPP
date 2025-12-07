<?php
// api/listar_vendas.php
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");

require_once "config.php";

$sql = "SELECT * FROM vendas_peixe ORDER BY data_venda DESC, id DESC";
$stmt = $pdo->query($sql);
$vendas = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($vendas);
