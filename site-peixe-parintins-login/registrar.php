<?php
session_start();
require_once "api/config.php";

if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$erro = "";
// Determina se o cadastro é para 'cliente' (padrão) ou 'vendedor'
$tipo_cadastro = $_GET["tipo"] ?? "cliente"; 

if (!in_array($tipo_cadastro, ['cliente', 'vendedor'])) {
    $tipo_cadastro = "cliente";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $senhaRaw = $_POST["senha"] ?? "";
    $tipo_post = trim($_POST["tipo"] ?? ""); // Pega o tipo do campo hidden no formulário
    $senhaConf = $_POST["senha_confirmacao"] ?? ""; // Seu campo de confirmação de senha

    if (!in_array($tipo_post, ['cliente', 'vendedor'])) {
        $erro = "Tipo de cadastro inválido.";
    } elseif ($nome === "" || $email === "" || $senhaRaw === "" || $senhaConf === "") {
        $erro = "Preencha todos os campos.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Digite um e-mail válido.";
    } elseif ($senhaRaw !== $senhaConf) {
        $erro = "As senhas não conferem.";
    } else {
        $senha = password_hash($senhaRaw, PASSWORD_DEFAULT);

        try {
            // 1. Verifica se já existe o e-mail
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email LIMIT 1");
            $stmt->bindValue(":email", $email);
            $stmt->execute();

            if ($stmt->fetch()) {
                $erro = "E-mail já está em uso!";
            } else {
                // 2. Insere o novo usuário, incluindo o campo 'tipo_usuario'
                // Certifique-se de que a coluna `tipo_usuario` exista na tabela `usuarios`
                $sql = "INSERT INTO usuarios (nome, email, senha, tipo_usuario) VALUES (:nome, :email, :senha, :tipo)";
                $stmt = $pdo->prepare($sql);
                
                $stmt->execute([
                    ":nome" => $nome,
                    ":email" => $email,
                    ":senha" => $senha,
                    ":tipo" => $tipo_post
                ]);
                
                // Redireciona para o login após o sucesso
                header("Location: login.php"); 
                exit;
            }
        } catch (Exception $e) {
            // Tratamento de erro geral (ex: erro de conexão, chave única)
            $erro = "Erro ao cadastrar. Tente novamente ou verifique a conexão com o banco de dados.";
        }
    }
}

$titulo_pagina = ($tipo_cadastro === 'vendedor') ? 'Cadastre-se como Vendedor' : 'Cadastre-se como Cliente';
$btn_texto = ($tipo_cadastro === 'vendedor') ? 'Criar conta de Vendedor' : 'Criar conta de Cliente';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($titulo_pagina) ?> — Peixe Regional</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body class="tela-login-clean">
  <div class="login-page-container">
    <div class="logo-area">
      <div class="logo-icon-clean">🐟</div>
      <div class="logo-text-clean">
        <span class="small-text">SISTEMA</span>
        <strong>PEIXE REGIONAL</strong>
      </div>
    </div>
    
    <div class="login-card-clean register-card">
      <h1 class="title-clean"><?= htmlspecialchars($titulo_pagina) ?></h1>

      <?php if (!empty($erro)): ?>
        <p class="erro-msg-clean"><?= htmlspecialchars($erro) ?></p>
      <?php endif; ?>

      <form method="POST">
        <input type="hidden" name="tipo" value="<?= htmlspecialchars($tipo_cadastro) ?>">
        
        <label class="label-clean">Nome</label>
        <input type="text" name="nome" required class="input-clean" value="<?= htmlspecialchars($nome ?? '') ?>">

        <label class="label-clean">E-mail</label>
        <input type="email" name="email" required class="input-clean" value="<?= htmlspecialchars($email ?? '') ?>">

        <label class="label-clean">Senha</label>
        <input type="password" name="senha" required class="input-clean">
        
        <label class="label-clean">Confirmar Senha</label>
        <input type="password" name="senha_confirmacao" required class="input-clean">

        <button class="btn-clean <?= ($tipo_cadastro === 'vendedor' ? 'btn-orange' : 'btn-blue') ?>" type="submit">
          <?= htmlspecialchars($btn_texto) ?>
        </button>
      </form>

      <p class="link-clean link-center">
        Já tem conta?
        <a href="login.php">Fazer Login</a>
      </p>
    </div>
  </div>
</body>
</html>