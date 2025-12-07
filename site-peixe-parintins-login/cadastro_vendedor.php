<?php
session_start();
require_once "api/config.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $responsavel = trim($_POST["responsavel"] ?? "");
    $loja        = trim($_POST["loja"] ?? "");
    $email       = trim($_POST["email"] ?? "");
    $documento   = trim($_POST["documento"] ?? "");
    $whatsapp    = trim($_POST["whatsapp"] ?? "");
    $senhaRaw    = $_POST["senha"] ?? "";
    $senhaConf   = $_POST["confirma_senha"] ?? "";
    $termos      = isset($_POST["termos"]);

    if ($responsavel === "" || $loja === "" || $email === "" || $senhaRaw === "" || $senhaConf === "") {
        $erro = "Preencha todos os campos obrigatórios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Digite um e-mail válido.";
    } elseif ($senhaRaw !== $senhaConf) {
        $erro = "As senhas não coincidem.";
    } elseif (!$termos) {
        $erro = "Você precisa aceitar os termos de uso.";
    } else {
        try {
            // Verifica se já existe vendedor com esse e-mail
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email LIMIT 1");
            $stmt->bindValue(":email", $email);
            $stmt->execute();

            if ($stmt->fetch()) {
                $erro = "Já existe uma conta com esse e-mail.";
            } else {
                $hash = password_hash($senhaRaw, PASSWORD_DEFAULT);

                // Aqui assumo tabela `usuarios` com (id, nome, email, senha)
                // Estou usando o NOME DA LOJA como 'nome' no banco
                $insert = $pdo->prepare("
                    INSERT INTO usuarios (nome, email, senha)
                    VALUES (:nome, :email, :senha)
                ");
                $insert->bindValue(":nome", $loja);
                $insert->bindValue(":email", $email);
                $insert->bindValue(":senha", $hash);
                $insert->execute();

                // Volta pro login com mensagem de sucesso
                header("Location: login.php?cadastro=vendedor");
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
    <title>Cadastro Vendedor - Peixe App</title>
    <style>
        /* --- RESET E VARIÁVEIS (TEMA ESCURO / OCEAN) --- */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        :root {
            --bg-dark: #020d1c;       /* Fundo da página (Azul Quase Preto) */
            --container-bg: #0b1a2e;  /* Fundo do Card (Azul Marinho) */
            --primary-blue: #29a8d1;  /* Ciano/Azul Piscina (Cor de Destaque) */
            --primary-hover: #228bac; /* Cor Hover */
            --text-white: #ffffff;
            --text-gray: #aab8c2;
            --input-bg: #162436;      /* Fundo do Input */
            --border-color: #1f3a52;  /* Bordas sutis */
        }

        body {
            background-color: var(--bg-dark);
            background-image: linear-gradient(to bottom right, #020d1c, #061426);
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

        /* --- CONTAINER PRINCIPAL --- */
        .register-container {
            background-color: var(--container-bg);
            width: 100%;
            max-width: 600px;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6);
            border: 1px solid var(--border-color);
        }

        /* --- CABEÇALHO --- */
        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .icon-header {
            font-size: 42px;
            display: block;
            margin-bottom: 10px;
            text-shadow: 0 0 10px rgba(41, 168, 209, 0.3);
        }

        .header h2 {
            font-size: 26px;
            font-weight: 700;
            color: var(--text-white);
            margin-bottom: 8px;
        }

        .header p {
            font-size: 14px;
            color: var(--text-gray);
            line-height: 1.4;
        }

        /* --- FORMULÁRIO --- */
        .input-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            color: var(--text-gray);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background-color: var(--input-bg);
            color: var(--text-white);
            font-size: 14px;
            outline: none;
            transition: all 0.3s ease;
        }

        input::placeholder {
            color: #4a5b6c;
        }

        input:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(41, 168, 209, 0.15);
        }

        .row {
            display: flex;
            gap: 15px;
        }
        .col {
            flex: 1;
        }

        /* --- CHECKBOX E TERMOS --- */
        .checkbox-group {
            display: flex;
            align-items: center;
            margin: 25px 0;
        }

        .checkbox-group input {
            width: auto;
            margin-right: 12px;
            cursor: pointer;
            accent-color: var(--primary-blue);
        }

        .checkbox-group label {
            text-transform: none;
            font-weight: normal;
            font-size: 13px;
            margin: 0;
            color: var(--text-gray);
            cursor: pointer;
        }

        .checkbox-group a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: bold;
        }
        .checkbox-group a:hover { text-decoration: underline; }

        /* --- BOTÃO --- */
        button.btn-submit {
            width: 100%;
            padding: 16px;
            background-color: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: background 0.3s, transform 0.2s;
            box-shadow: 0 5px 15px rgba(41, 168, 209, 0.2);
        }

        button.btn-submit:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
        }

        /* --- RODAPÉ --- */
        .footer-note {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
            color: var(--text-gray);
        }
        .footer-note a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: bold;
        }
        .footer-note a:hover { text-decoration: underline; }

        @media (max-width: 600px) {
            .row { flex-direction: column; gap: 0; }
            .register-container { padding: 30px 20px; }
        }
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
            <span class="icon-header">⚓</span>
            <h2>Cadastro de Vendedor</h2>
            <p>Junte-se à maior rede de peixe regional. Gerencie suas vendas e clientes em um só lugar.</p>
        </div>

        <form method="POST">
            <div class="input-group">
                <label for="responsavel">Nome do Responsável</label>
                <input type="text" id="responsavel" name="responsavel"
                       placeholder="Ex: João Ribeirinho" required>
            </div>

            <div class="input-group">
                <label for="loja">Nome da Peixaria / Barco</label>
                <input type="text" id="loja" name="loja"
                       placeholder="Ex: Peixaria do Porto" required>
            </div>

            <div class="input-group">
                <label for="email">E-mail Comercial</label>
                <input type="email" id="email" name="email"
                       placeholder="contato@seunegocio.com" required>
            </div>

            <div class="row">
                <div class="col input-group">
                    <label for="documento">CNPJ ou CPF</label>
                    <input type="text" id="documento" name="documento"
                           placeholder="00.000.000/0000-00" maxlength="18" required>
                </div>
                <div class="col input-group">
                    <label for="whatsapp">WhatsApp de Vendas</label>
                    <input type="tel" id="whatsapp" name="whatsapp"
                           placeholder="(00) 00000-0000" maxlength="15" required>
                </div>
            </div>

            <div class="row">
                <div class="col input-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha"
                           placeholder="Mínimo 6 caracteres" required>
                </div>
                <div class="col input-group">
                    <label for="confirma_senha">Confirmar Senha</label>
                    <input type="password" id="confirma_senha" name="confirma_senha"
                           placeholder="Repita a senha" required>
                </div>
            </div>

            <div class="checkbox-group">
                <input type="checkbox" id="termos" name="termos" required>
                <label for="termos">
                    Declaro que li e aceito os <a href="#">Termos de Uso</a> da plataforma.
                </label>
            </div>

            <button type="submit" class="btn-submit">Criar Painel do Vendedor</button>
        </form>

        <div class="footer-note">
            Já possui cadastro? <a href="login.php">Fazer Login</a>
        </div>
    </div>

    <!-- SCRIPTS PARA MÁSCARAS -->
    <script>
        // Documento (CPF/CNPJ)
        const inputDoc = document.getElementById('documento');
        inputDoc.addEventListener('keyup', function(e) {
            let value = e.target.value.replace(/\D/g, "");
            
            if (value.length <= 11) {
                value = value.replace(/(\d{3})(\d)/, "$1.$2");
                value = value.replace(/(\d{3})(\d)/, "$1.$2");
                value = value.replace(/(\d{3})(\d{1,2})$/, "$1-$2");
            } else {
                value = value.slice(0, 14);
                value = value.replace(/^(\d{2})(\d)/, "$1.$2");
                value = value.replace(/^(\d{2})\.(\d{3})(\d)/, "$1.$2.$3");
                value = value.replace(/\.(\d{3})(\d)/, ".$1/$2");
                value = value.replace(/(\d{4})(\d)/, "$1-$2");
            }
            
            e.target.value = value;
        });

        // WhatsApp
        const inputTel = document.getElementById('whatsapp');
        inputTel.addEventListener('keyup', function(e) {
            let value = e.target.value.replace(/\D/g, "");
            value = value.replace(/^(\d{2})(\d)/g, "($1) $2");
            value = value.replace(/(\d)(\d{4})$/, "$1-$2");
            e.target.value = value;
        });
    </script>

</body>
</html>
