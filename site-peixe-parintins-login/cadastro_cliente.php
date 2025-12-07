<?php
session_start();
require_once "api/config.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome     = trim($_POST["nome"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $cpf      = trim($_POST["cpf"] ?? "");
    $telefone = trim($_POST["telefone"] ?? "");
    $senhaRaw = $_POST["senha"] ?? "";

    if ($nome === "" || $email === "" || $senhaRaw === "") {
        $erro = "Preencha todos os campos obrigatórios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Digite um e-mail válido.";
    } else {
        try {
            // verifica se já existe usuário com esse e-mail
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email LIMIT 1");
            $stmt->bindValue(":email", $email);
            $stmt->execute();

            if ($stmt->fetch()) {
                $erro = "Já existe uma conta com esse e-mail.";
            } else {
                $hash = password_hash($senhaRaw, PASSWORD_DEFAULT);

                // assumindo tabela `usuarios` com colunas (id, nome, email, senha)
                $insert = $pdo->prepare("
                    INSERT INTO usuarios (nome, email, senha)
                    VALUES (:nome, :email, :senha)
                ");
                $insert->bindValue(":nome", $nome);
                $insert->bindValue(":email", $email);
                $insert->bindValue(":senha", $hash);
                $insert->execute();

                // volta pro login com mensagem de sucesso
                header("Location: login.php?cadastro=cliente");
                exit;
            }
        } catch (PDOException $e) {
            $erro = "Erro ao cadastrar. Tente novamente.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Cliente - Peixe Regional</title>
    <style>
        /* --- RESET E VARIÁVEIS (TEMA ESCURO) --- */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        :root {
            --bg-dark: #020d1c;
            --container-bg: #0b1a2e;
            --primary-blue: #29a8d1; /* Azul Ciano */
            --primary-hover: #228bac;
            --text-white: #ffffff;
            --text-gray: #aab8c2;
            --input-bg: #162436;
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
            padding: 20px;
        }

        /* alerta de erro */
        .alerta-erro {
            position: fixed;
            top: 18px;
            left: 50%;
            transform: translateX(-50%);
            padding: 10px 18px;
            border-radius: 999px;
            font-size: 13px;
            border: 1px solid #f97373;
            background-color: #020818;
            color: #fecaca;
            box-shadow: 0 6px 18px rgba(0,0,0,0.7);
            z-index: 100;
        }

        .register-container {
            background-color: var(--container-bg);
            width: 100%;
            max-width: 500px;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            border: 1px solid var(--border-color);
        }

        .header { text-align: center; margin-bottom: 30px; }
        .header h2 { font-size: 26px; font-weight: 700; margin-bottom: 10px; }
        .header p { font-size: 14px; color: var(--text-gray); }

        .input-group { margin-bottom: 15px; }

        label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            color: var(--text-gray);
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background-color: var(--input-bg);
            color: var(--text-white);
            outline: none;
            transition: 0.3s;
        }
        input::placeholder {
            color: #4a5b6c;
        }
        input:focus { border-color: var(--primary-blue); }

        /* Botão */
        button {
            width: 100%;
            padding: 15px;
            background-color: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            text-transform: uppercase;
            margin-top: 10px;
            transition: 0.2s;
        }
        button:hover { background-color: var(--primary-hover); transform: translateY(-2px); }

        .footer-link {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
            color: var(--text-gray);
        }
        .footer-link a { color: var(--primary-blue); text-decoration: none; font-weight: bold; }

        /* Checkbox */
        .checkbox-group { display: flex; align-items: center; margin: 20px 0; }
        .checkbox-group input { width: auto; margin-right: 10px; }
        .checkbox-group label { margin: 0; font-weight: normal; font-size: 13px; }
    </style>
</head>
<body>

    <?php if (!empty($erro)): ?>
        <div class="alerta-erro">
            <?= htmlspecialchars($erro) ?>
        </div>
    <?php endif; ?>

    <div class="register-container">
        <div class="header">
            <span style="font-size: 40px; display:block; margin-bottom:10px;">🐟</span>
            <h2>Criar Conta Cliente</h2>
            <p>Cadastre-se para comprar peixes frescos.</p>
        </div>

        <form method="POST" id="formCliente">
            <div class="input-group">
                <label for="nome">Nome Completo</label>
                <input type="text" id="nome" name="nome" placeholder="Seu nome" required>
            </div>

            <div class="input-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="seu@email.com" required>
            </div>

            <div class="input-group">
                <label for="cpf">CPF</label>
                <input type="text" id="cpf" name="cpf" placeholder="000.000.000-00" maxlength="14">
            </div>

            <div class="input-group">
                <label for="telefone">Celular / WhatsApp</label>
                <input type="tel" id="telefone" name="telefone" placeholder="(00) 00000-0000" maxlength="15">
            </div>

            <div class="input-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="Crie uma senha" required>
            </div>

            <div class="checkbox-group">
                <input type="checkbox" id="ofertas" name="ofertas">
                <label for="ofertas">Quero receber ofertas de peixes frescos.</label>
            </div>

            <button type="submit">Finalizar Cadastro</button>
        </form>

        <div class="footer-link">
            Já tem conta? <a href="login.php">Fazer Login</a>
        </div>
    </div>

    <script>
        // Máscara CPF
        const inputCPF = document.getElementById('cpf');
        if (inputCPF) {
            inputCPF.addEventListener('keyup', function(e) {
                let v = e.target.value.replace(/\D/g, "");
                v = v.replace(/(\d{3})(\d)/, "$1.$2");
                v = v.replace(/(\d{3})(\d)/, "$1.$2");
                v = v.replace(/(\d{3})(\d{1,2})$/, "$1-$2");
                e.target.value = v;
            });
        }

        // Máscara Telefone
        const inputTel = document.getElementById('telefone');
        if (inputTel) {
            inputTel.addEventListener('keyup', function(e) {
                let v = e.target.value.replace(/\D/g, "");
                v = v.replace(/^(\d{2})(\d)/g, "($1) $2");
                v = v.replace(/(\d)(\d{4})$/, "$1-$2");
                e.target.value = v;
            });
        }
    </script>
</body>
</html>
