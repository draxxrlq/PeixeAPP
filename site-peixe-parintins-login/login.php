<?php
session_start();
require_once "api/config.php";

// Se já estiver logado, manda direto pro lugar certo
if (isset($_SESSION["user_id"])) {
    if (isset($_SESSION["user_tipo"]) && $_SESSION["user_tipo"] === "vendedor") {
        header("Location: index2.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$erro = "";
$mensagemSucesso = "";

// Mensagens depois do cadastro
if (isset($_GET["cadastro"]) && $_GET["cadastro"] === "cliente") {
    $mensagemSucesso = "Conta de cliente criada com sucesso! Agora é só entrar.";
}
if (isset($_GET["cadastro"]) && $_GET["cadastro"] === "vendedor") {
    $mensagemSucesso = "Conta de vendedor criada com sucesso! Agora é só entrar.";
}

// Tratando o login
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $senha = trim($_POST["senha"] ?? "");
    $tipo  = $_POST["tipo"] ?? "cliente"; // cliente ou vendedor

    if ($email === "" || $senha === "") {
        $erro = "Preencha e-mail e senha.";
    } else {
        try {
            $sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(":email", $email);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($senha, $user["senha"])) {
                $_SESSION["user_id"]    = $user["id"];
                $_SESSION["user_nome"]  = $user["nome"];
                $_SESSION["user_email"] = $user["email"];
                $_SESSION["user_tipo"]  = $tipo;

                // REDIRECIONA DE ACORDO COM O TIPO
                if ($tipo === "vendedor") {
                    header("Location: index2.php"); // painel de cadastro / admin
                } else {
                    header("Location: index.php"); // área de peixes do cliente
                }
                exit;
            } else {
                $erro = "E-mail ou senha inválidos.";
            }
        } catch (PDOException $e) {
            $erro = "Erro ao tentar logar. Tente novamente.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Peixe Regional</title>
    <style>
        /* --- RESET E FONTE --- */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        /* --- CONFIGURAÇÃO DAS CORES (TEMA DARK/OCEANO) --- */
        :root {
            --bg-dark: #020d1c;       /* Fundo da página (quase preto/azul) */
            --container-bg: #0b1a2e;  /* Fundo do cartão (Azul marinho) */
            --primary-blue: #29a8d1;  /* O Azul claro do botão (Cyan) */
            --primary-hover: #228bac; /* Azul um pouco mais escuro pro hover */
            --text-white: #ffffff;
            --text-gray: #aab8c2;
            --input-bg: #162436;      /* Fundo do input escuro */
            --border-color: #2c3e50;
        }

        body {
            background-color: var(--bg-dark);
            background-image: linear-gradient(to bottom, #020d1c, #051525);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: var(--text-white);
        }

        /* --- ALERTAS --- */
        .alerta {
            position: fixed;
            top: 18px;
            left: 50%;
            transform: translateX(-50%);
            padding: 10px 18px;
            border-radius: 999px;
            font-size: 13px;
            border: 1px solid;
            background-color: #020818;
            box-shadow: 0 6px 18px rgba(0,0,0,0.6);
            z-index: 100;
        }

        .alerta-erro {
            border-color: #f97373;
            color: #fecaca;
        }

        .alerta-sucesso {
            border-color: #22c55e;
            color: #bbf7d0;
        }

        /* --- CONTAINER PRINCIPAL --- */
        .main-container {
            background-color: var(--container-bg);
            width: 100%;
            max-width: 1000px;
            display: flex;
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            border: 1px solid var(--border-color);
            padding: 20px 0;
            overflow: hidden;
        }

        /* --- LADOS (Vendedor e Cliente) --- */
        .side {
            flex: 1;
            padding: 40px 50px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        /* --- LINHA DIVISÓRIA CENTRAL --- */
        .divider {
            width: 1px;
            background-color: var(--border-color);
            margin: 20px 0;
        }

        /* --- TIPOGRAFIA --- */
        h2 {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-white);
            margin-bottom: 10px;
        }

        p.subtitle {
            font-size: 14px;
            color: var(--text-gray);
            margin-bottom: 30px;
            line-height: 1.4;
        }

        /* --- FORMULÁRIOS --- */
        .form-content {
            width: 100%;
            animation: fadeIn 0.4s ease-in-out;
        }

        input {
            width: 100%;
            padding: 14px;
            margin-bottom: 15px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background-color: var(--input-bg);
            color: var(--text-white);
            outline: none;
            transition: border 0.3s;
        }

        input::placeholder {
            color: #5d6d7e;
        }

        input:focus {
            border-color: var(--primary-blue);
        }

        /* --- BOTÕES (Estilo da Foto 2) --- */
        button,
        .btn-link {
            width: 100%;
            padding: 14px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
            text-align: center;
        }

        /* Botão Principal (Entrar) - AZUL CIANO */
        .btn-primary {
            background-color: var(--primary-blue);
            color: white;
            border: none;
            box-shadow: 0 4px 15px rgba(41, 168, 209, 0.2);
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
        }

        /* Botão Secundário (Criar conta) - OUTLINE */
        .btn-secondary {
            background-color: transparent;
            color: var(--primary-blue);
            border: 1px solid var(--primary-blue);
            margin-top: 15px;
            text-decoration: none;
        }

        .btn-secondary:hover {
            background-color: rgba(41, 168, 209, 0.1);
            color: white;
        }

        /* --- RESPONSIVIDADE --- */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
                width: 90%;
                margin: 20px 0;
            }
            .divider {
                width: 100%;
                height: 1px;
                margin: 0;
            }
            .side { padding: 30px 20px; }
        }
    </style>
</head>
<body>

    <?php if (!empty($erro)): ?>
        <div class="alerta alerta-erro">
            <?= htmlspecialchars($erro) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($mensagemSucesso)): ?>
        <div class="alerta alerta-sucesso">
            <?= htmlspecialchars($mensagemSucesso) ?>
        </div>
    <?php endif; ?>

    <div class="main-container">

        <!-- ================= LADO ESQUERDO: VENDEDOR ================= -->
        <div class="side">
            <div id="vendedor-login" class="form-content">
                <h2>Área do Vendedor</h2>
                <p class="subtitle">Acesse seu painel para gerenciar vendas e produtos.</p>
                
                <!-- LOGIN VENDEDOR REAL (PHP) -->
                <form method="POST">
                    <input type="hidden" name="tipo" value="vendedor">
                    <input type="email" name="email" placeholder="E-mail do vendedor" required>
                    <input type="password" name="senha" placeholder="Senha" required>
                    <button type="submit" class="btn-primary">Entrar no Painel</button>
                </form>

                <!-- Vai para página de cadastro de vendedor -->
                <a href="cadastro_vendedor.php" class="btn-link btn-secondary">Quero ser um vendedor</a>
            </div>
        </div>

        <!-- LINHA DIVISÓRIA -->
        <div class="divider"></div>

        <!-- ================= LADO DIREITO: CLIENTE ================= -->
        <div class="side">
            <div id="cliente-login" class="form-content">
                <h2>Área do Cliente</h2>
                <p class="subtitle">Faça login para encomendar seu peixe fresco.</p>
                
                <!-- LOGIN CLIENTE REAL (PHP) -->
                <form method="POST">
                    <input type="hidden" name="tipo" value="cliente">
                    <input type="email" name="email" placeholder="Seu e-mail" required>
                    <input type="password" name="senha" placeholder="Sua senha" required>
                    <button type="submit" class="btn-primary">Entrar na Loja</button>
                </form>

                <!-- Vai para página de cadastro de cliente -->
                <a href="cadastro_cliente.php" class="btn-link btn-secondary">Esta é minha primeira compra</a>
            </div>
        </div>

    </div>

</body>
</html>
