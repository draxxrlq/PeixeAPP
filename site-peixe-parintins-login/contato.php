<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$nome = $_SESSION["user_nome"] ?? "Usuário";
$tipo = $_SESSION["user_tipo"] ?? "cliente";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contato - Parintins Peixe Regional</title>
  
  <style>
    /* --- CSS EMBUTIDO (Tema Dark Ocean) --- */
    :root {
        --bg-dark: #020d1c;
        --card-bg: #0b1a2e;
        --primary-cyan: #29a8d1;
        --primary-hover: #228bac;
        --text-white: #ffffff;
        --text-gray: #aab8c2;
        --input-bg: #162436;
        --border-color: #1f3a52;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; }

    body {
        background-color: var(--bg-dark);
        color: var(--text-white);
        background-image: linear-gradient(to bottom right, #020d1c, #051525);
        min-height: 100vh;
        display: flex; flex-direction: column;
    }

    /* --- NAVBAR --- */
    .topbar {
        background: var(--card-bg);
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-bottom: 1px solid var(--border-color);
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: 0 4px 20px rgba(0,0,0,0.4);
    }
    .topbar-content {
        width: 100%; max-width: 1200px; padding: 0 20px;
        display: flex; justify-content: space-between; align-items: center;
    }
    .logo { display: flex; align-items: center; gap: 10px; font-size: 20px; font-weight: 800; }
    .logo-text span { color: var(--text-white); }
    .logo-text strong { color: var(--primary-cyan); }
    
    .main-nav { display: flex; gap: 20px; }
    .main-nav a { text-decoration: none; color: var(--text-gray); font-size: 14px; transition: 0.3s; }
    .main-nav a:hover, .main-nav a[data-page-link="contato"] { color: var(--primary-cyan); }
    
    .user-area { font-size: 14px; color: var(--text-gray); display: flex; align-items: center; gap: 15px; }
    .btn-ghost-sm { color: var(--text-white); border: 1px solid var(--border-color); padding: 5px 15px; border-radius: 20px; text-decoration: none; transition: 0.3s; font-size: 12px;}
    .btn-ghost-sm:hover { border-color: var(--primary-cyan); color: var(--primary-cyan); }

    /* --- LAYOUT PRINCIPAL --- */
    .tela-centro { padding: 40px 20px; max-width: 1200px; margin: 0 auto; width: 100%; flex: 1; }
    
    .header-pagina { text-align: center; margin-bottom: 50px; }
    .titulo-pagina { font-size: 36px; font-weight: 700; margin-bottom: 10px; color: white; }
    .subtitulo-pagina { color: var(--text-gray); font-size: 16px; max-width: 600px; margin: 0 auto; }

    /* Grid do Contato */
    .contato-layout {
        display: grid;
        grid-template-columns: 2fr 1fr; /* Form maior, Info menor */
        gap: 40px;
        align-items: start;
    }

    /* Card do Formulário */
    .form-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.3);
    }

    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-size: 12px; color: var(--text-gray); margin-bottom: 8px; text-transform: uppercase; font-weight: 600; letter-spacing: 0.5px; }
    
    .form-group input, .form-group textarea {
        width: 100%;
        background: var(--input-bg);
        border: 1px solid var(--border-color);
        color: white;
        padding: 15px;
        border-radius: 6px;
        outline: none;
        font-size: 14px;
        transition: 0.3s;
    }
    .form-group input:focus, .form-group textarea:focus {
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 2px rgba(41, 168, 209, 0.1);
    }
    textarea { resize: vertical; min-height: 120px; }

    .btn-full {
        width: 100%;
        background: var(--primary-cyan);
        color: white;
        border: none;
        padding: 16px;
        border-radius: 6px;
        font-weight: bold;
        font-size: 16px;
        cursor: pointer;
        text-transform: uppercase;
        transition: 0.3s;
        margin-top: 10px;
    }
    .btn-full:hover { background: var(--primary-hover); transform: translateY(-2px); }

    /* Sidebar de Info */
    .contato-info {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .info-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 25px;
        transition: 0.3s;
    }
    .info-card:hover { transform: translateY(-5px); border-color: var(--primary-cyan); }

    .info-header { display: flex; align-items: center; gap: 15px; margin-bottom: 10px; }
    .info-icon { font-size: 24px; background: rgba(41, 168, 209, 0.1); width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 50%; color: var(--primary-cyan); }
    
    .info-card h4 { color: white; font-size: 16px; margin: 0; }
    .info-card p { color: var(--text-gray); font-size: 14px; margin: 0; line-height: 1.5; margin-left: 65px; margin-top: -25px;} /* Ajuste fino layout */

    /* Footer */
    .footer { background: var(--card-bg); border-top: 1px solid var(--border-color); padding: 30px 0; margin-top: auto; font-size: 13px; color: var(--text-gray); }
    .footer-content { max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; }
    .social-icons a { color: var(--text-gray); text-decoration: none; margin-left: 10px; font-size: 16px; }
    .social-icons a:hover { color: var(--primary-cyan); }

    /* Responsividade */
    @media (max-width: 768px) {
        .contato-layout { grid-template-columns: 1fr; }
        .info-card p { margin-left: 0; margin-top: 10px; }
        .topbar-content { flex-direction: column; height: auto; padding: 15px; gap: 10px; }
        .topbar { height: auto; }
        .main-nav { flex-wrap: wrap; justify-content: center; }
    }
  </style>
</head>
<body data-page="contato">

  <!-- TOPO / MENU -->
  <header class="topbar">
    <div class="topbar-content">
      <div class="logo">
        <div class="logo-icon">🐟</div>
        <div class="logo-text">
          <span>Parintins</span>
          <strong>Peixe Regional</strong>
        </div>
      </div>

      <nav class="main-nav">
        <?php if ($tipo === "vendedor"): ?>
            <a href="index2.php" data-page-link="home">Início</a>
            <a href="cadastro.php" data-page-link="cadastro">Cadastro</a>
            <a href="controle.php" data-page-link="controle">Controle</a>
            <a href="patrocinadores.php">Patrocinadores</a>
            <a href="sobre.php" data-page-link="sobre">Sobre</a>
            <a href="contato.php" data-page-link="contato" style="color: var(--primary-cyan);">Contato</a>
        <?php else: ?>
            <a href="index.php" data-page-link="home">Início</a>
            <a href="peixes.php" data-page-link="peixes">Peixes</a>
            <a href="patrocinadores.php">Patrocinadores</a>
            <a href="sobre.php" data-page-link="sobre">Sobre</a>
            <a href="contato.php" data-page-link="contato" style="color: var(--primary-cyan);">Contato</a>
        <?php endif; ?>
      </nav>


      <div class="user-area">
        <?php if (isset($_SESSION["user_id"])): ?>
          <span class="user-name">Olá, <?= htmlspecialchars($_SESSION["user_nome"]) ?></span>
          <a href="logout.php" class="btn-ghost-sm">Sair</a>
        <?php else: ?>
          <a href="login.php" class="btn-ghost-sm">Entrar</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <main class="tela-centro">
    
    <div class="header-pagina">
      <h1 class="titulo-pagina">Fale conosco</h1>
      <p class="subtitulo-pagina">Tem alguma dúvida, sugestão ou quer ser um parceiro? Envie uma mensagem.</p>
    </div>

    <div class="contato-layout">
      
      <!-- FORMULÁRIO -->
      <form class="form-card form-contato">
        <div class="form-group">
          <label for="nomeContato">Seu Nome</label>
          <input type="text" id="nomeContato" placeholder="Ex: João Silva" required />
        </div>
        
        <div class="form-group">
          <label for="emailContato">Seu E-mail</label>
          <input type="email" id="emailContato" placeholder="contato@exemplo.com" required />
        </div>
        
        <div class="form-group">
          <label for="mensagemContato">Mensagem</label>
          <textarea id="mensagemContato" placeholder="Escreva aqui sua dúvida ou sugestão..."></textarea>
        </div>
        
        <button type="submit" class="btn-full">📩 Enviar Mensagem</button>
        <p class="form-hint" style="text-align: center; margin-top: 15px; color: var(--primary-cyan);"></p>
      </form>

      <!-- BARRA LATERAL (INFO) -->
      <aside class="contato-info">
        
        <div class="info-card">
          <div class="info-header">
            <span class="info-icon">📍</span>
            <h4>Região de Atuação</h4>
          </div>
          <p>Atendemos Parintins–AM, Mercado Municipal e Comunidades Ribeirinhas próximas.</p>
        </div>

        <div class="info-card">
          <div class="info-header">
            <span class="info-icon">📧</span>
            <h4>E-mail</h4>
          </div>
          <p>suporte@peixeregional.com</p>
        </div>

        <div class="info-card">
          <div class="info-header">
            <span class="info-icon">📱</span>
            <h4>WhatsApp</h4>
          </div>
          <p>(92) 9 9999-9999</p>
        </div>

        <div class="info-card">
          <div class="info-header">
            <span class="info-icon">🏪</span>
            <h4>Pontos de Venda</h4>
          </div>
          <p>Feira da Francesa e Mercado Municipal (Box 12).</p>
        </div>

      </aside>

    </div>
  </main>

  <!-- RODAPÉ -->
  <footer class="footer">
    <div class="container footer-content">
      <div class="footer-left">
        <span>© 2025 Parintins Peixe Regional.</span>
      </div>

      <div class="footer-right">
        <span>Siga nas redes:</span>
        <div class="social-icons">
          <a href="https://facebook.com" target="_blank">f</a>
          <a href="https://instagram.com" target="_blank">⌾</a>
          <a href="https://wa.me/5592999999999" target="_blank">✆</a>
        </div>
      </div>
    </div>
  </footer>

  <script src="script.js"></script>
</body>
</html>