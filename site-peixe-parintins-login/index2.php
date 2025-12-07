<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$nome = $_SESSION["user_nome"] ?? "Vendedor";
$tipo = $_SESSION["user_tipo"] ?? "cliente";

// garante que só vendedor acesse este painel
if ($tipo !== "vendedor") {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Painel do Vendedor - Parintins Peixe Regional</title>
  
  <style>
    /* --- CSS EMBUTIDO (Tema Dark Ocean) --- */
    :root {
        --bg-dark: #020d1c;
        --card-bg: #0b1a2e;
        --primary-cyan: #29a8d1;
        --primary-hover: #228bac;
        --text-white: #ffffff;
        --text-gray: #aab8c2;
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
    .main-nav a:hover, .main-nav a.active { color: var(--primary-cyan); }
    
    .user-area { font-size: 14px; color: var(--text-gray); display: flex; align-items: center; gap: 15px; }
    .btn-ghost-sm { color: var(--text-white); border: 1px solid var(--border-color); padding: 5px 15px; border-radius: 20px; text-decoration: none; transition: 0.3s; font-size: 12px;}
    .btn-ghost-sm:hover { border-color: var(--primary-cyan); color: var(--primary-cyan); }

    /* --- HERO SECTION (DESTAQUE VENDEDOR) --- */
    .hero-section {
        padding: 60px 20px;
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 50px;
    }

    .hero-text { flex: 1; max-width: 600px; }
    
    .hero-title {
        font-size: 48px;
        font-weight: 800;
        margin-bottom: 20px;
        line-height: 1.1;
        background: linear-gradient(90deg, #fff, #29a8d1);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-desc { font-size: 18px; color: var(--text-gray); margin-bottom: 30px; line-height: 1.6; }

    .hero-buttons { display: flex; gap: 15px; margin-bottom: 40px; }

    .btn-primary {
        background: var(--primary-cyan);
        color: white;
        text-decoration: none;
        padding: 15px 30px;
        border-radius: 8px;
        font-weight: bold;
        transition: 0.3s;
        box-shadow: 0 4px 15px rgba(41, 168, 209, 0.3);
    }
    .btn-primary:hover { background: var(--primary-hover); transform: translateY(-2px); }

    .btn-outline {
        background: transparent;
        color: var(--text-white);
        text-decoration: none;
        padding: 15px 30px;
        border-radius: 8px;
        font-weight: bold;
        border: 1px solid var(--border-color);
        transition: 0.3s;
    }
    .btn-outline:hover { border-color: var(--primary-cyan); color: var(--primary-cyan); }

    /* Card Informativo Pequeno */
    .info-box {
        background: rgba(11, 26, 46, 0.6);
        border-left: 4px solid var(--primary-cyan);
        padding: 20px;
        border-radius: 8px;
    }
    .info-box h3 { font-size: 16px; margin-bottom: 10px; color: white; }
    .info-box li { list-style: none; font-size: 14px; color: var(--text-gray); margin-bottom: 5px; display: flex; align-items: center; gap: 8px;}
    .info-box li::before { content: "•"; color: var(--primary-cyan); font-weight: bold; }

    /* Imagem Hero */
    .hero-image { flex: 1; display: flex; justify-content: center; position: relative; }
    .hero-image::before {
        content: '';
        position: absolute;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(41, 168, 209, 0.15) 0%, rgba(2, 13, 28, 0) 70%);
        border-radius: 50%;
        z-index: -1;
    }
    .hero-image img {
        width: 100%; max-width: 500px;
        filter: drop-shadow(0 20px 40px rgba(0,0,0,0.5));
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
        100% { transform: translateY(0px); }
    }

    /* --- SHORTCUTS (ATALHOS) --- */
    .shortcuts-section {
        max-width: 1200px;
        margin: 0 auto 60px;
        padding: 0 20px;
    }
    .section-title { font-size: 18px; color: var(--text-gray); margin-bottom: 20px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; }

    .shortcuts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }

    .shortcut-card {
        background: var(--card-bg);
        padding: 25px;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        text-align: center;
        text-decoration: none;
        transition: 0.3s;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .shortcut-card:hover {
        transform: translateY(-5px);
        border-color: var(--primary-cyan);
        background: #0e213a;
    }
    
    .shortcut-icon { font-size: 32px; margin-bottom: 15px; }
    .shortcut-label { color: var(--text-white); font-weight: bold; font-size: 16px; margin-bottom: 5px; }
    .shortcut-desc { color: var(--text-gray); font-size: 12px; }

    /* Footer */
    .footer { background: var(--card-bg); border-top: 1px solid var(--border-color); padding: 30px 0; margin-top: auto; font-size: 13px; color: var(--text-gray); }
    .footer-content { max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; }
    .social-icons a { color: var(--text-gray); text-decoration: none; margin-left: 10px; font-size: 16px; }
    .social-icons a:hover { color: var(--primary-cyan); }

    /* Responsividade */
    @media (max-width: 900px) {
        .hero-section { flex-direction: column-reverse; text-align: center; padding-top: 30px; }
        .hero-buttons { justify-content: center; }
        .hero-image::before { width: 300px; height: 300px; }
        .info-box { text-align: left; }
        .topbar-content { flex-direction: column; height: auto; padding: 15px; gap: 10px; }
        .topbar { height: auto; }
        .main-nav { flex-wrap: wrap; justify-content: center; }
    }
  </style>
</head>
<body data-page="home">

  <!-- TOPO / MENU (EXCLUSIVO PARA VENDEDOR) -->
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
        <!-- Links focados na gestão -->
        <a href="index2.php" class="active" style="color: var(--primary-cyan);">Início</a>
        <a href="cadastro.php">Cadastro</a>
        <a href="controle.php">Controle</a>
        <a href="patrocinadores.php">Patrocinadores</a>
        <a href="sobre.php">Sobre</a>
        <a href="contato.php">Contato</a>
      </nav>


      <div class="user-area">
        <?php if (isset($_SESSION["user_id"])): ?>
          <span class="user-name">Olá, <strong><?= htmlspecialchars($_SESSION["user_nome"]) ?></strong> (Vendedor)</span>
          <a href="logout.php" class="btn-ghost-sm">Sair</a>
        <?php else: ?>
          <a href="login.php" class="btn-ghost-sm">Entrar</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <main>
    
    <!-- DESTAQUE PRINCIPAL (FOCADO EM GESTÃO) -->
    <section class="hero-section">
      <div class="hero-text">
        <h1 class="hero-title">Gerencie sua Peixaria com facilidade</h1>
        <p class="hero-desc">
          Bem-vindo ao seu painel de controle. Registre vendas, acompanhe o fluxo de caixa e gerencie o estoque de Tambaqui e Pirarucu em um só lugar.
        </p>

        <div class="hero-buttons">
          <a href="cadastro.php" class="btn-primary">Registrar Venda</a>
          <a href="controle.php" class="btn-outline">Ver Relatórios</a>
        </div>

        <div class="info-box">
          <h3>Seu negócio em outro nível</h3>
          <ul>
            <li>Adeus ao caderninho de papel.</li>
            <li>Controle total de peso (kg) e faturamento.</li>
            <li>Histórico completo de clientes e vendas.</li>
          </ul>
        </div>
      </div>

      <div class="hero-image">
        <!-- Imagem de peixe ou elemento de gestão/dashboard -->
        <img src="img/v.png" alt="Gestão Peixe">
      </div>
    </section>

    <!-- ATALHOS RÁPIDOS (VENDEDOR) -->
    <section class="shortcuts-section">
      <h3 class="section-title">Painel Rápido</h3>
      <div class="shortcuts-grid">
        
        <a href="cadastro.php" class="shortcut-card">
          <span class="shortcut-icon">📝</span>
          <span class="shortcut-label">Nova Venda</span>
          <span class="shortcut-desc">Cadastrar saída de peixe</span>
        </a>

        <a href="controle.php" class="shortcut-card">
          <span class="shortcut-icon">📊</span>
          <span class="shortcut-label">Controle Financeiro</span>
          <span class="shortcut-desc">Ver quanto vendeu hoje</span>
        </a>

        <!-- Link útil para o vendedor ver como está a "vitrine" -->
        <a href="peixes.php" class="shortcut-card">
          <span class="shortcut-icon">👁️</span>
          <span class="shortcut-label">Ver Loja</span>
          <span class="shortcut-desc">Visualizar catálogo de preços</span>
        </a>

        <a href="contato.php" class="shortcut-card">
          <span class="shortcut-icon">🛠️</span>
          <span class="shortcut-label">Suporte Técnico</span>
          <span class="shortcut-desc">Ajuda com o sistema</span>
        </a>

      </div>
    </section>

  </main>

  <!-- RODAPÉ -->
  <footer class="footer">
    <div class="container footer-content">
      <div class="footer-left">
        <span>© 2025 Parintins Peixe Regional. Todos os direitos reservados.</span>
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