<?php
// api/salvar_venda.php
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");

require_once "config.php";

$body = file_get_contents("php://input");
$dados = json_decode($body, true);

if (!$dados) {
    http_response_code(400);
    echo json_encode(["erro" => "JSON inválido"]);
    exit;
}

$cliente     = trim($dados["cliente"] ?? "");
$telefone    = trim($dados["telefone"] ?? "");
$especie     = trim($dados["especie"] ?? "");
$peso        = floatval($dados["peso"] ?? 0);
$precoKg     = floatval($dados["precoKg"] ?? 0);
$desconto    = floatval($dados["desconto"] ?? 0);
$dataVenda   = $dados["dataVenda"] ?? "";
$pagamento   = trim($dados["pagamento"] ?? "");
$observacoes = trim($dados["observacoes"] ?? "");
$totalFinal  = floatval($dados["totalFinal"] ?? 0);

if ($cliente === "" || $especie === "" || !$peso || !$precoKg || $dataVenda === "") {
    http_response_code(400);
    echo json_encode(["erro" => "Campos obrigatórios não preenchidos."]);
    exit;
}

$sql = "INSERT INTO vendas_peixe
        (cliente, telefone, especie, peso, preco_kg, desconto, total_final,
         data_venda, pagamento, observacoes)
        VALUES
        (:cliente, :telefone, :especie, :peso, :preco_kg, :desconto, :total_final,
         :data_venda, :pagamento, :observacoes)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":cliente"     => $cliente,
    ":telefone"    => $telefone,
    ":especie"     => $especie,
    ":peso"        => $peso,
    ":preco_kg"    => $precoKg,
    ":desconto"    => $desconto,
    ":total_final" => $totalFinal,
    ":data_venda"  => $dataVenda,
    ":pagamento"   => $pagamento,
    ":observacoes" => $observacoes,
]);

echo json_encode(["ok" => true, "id" => $pdo->lastInsertId()]);
