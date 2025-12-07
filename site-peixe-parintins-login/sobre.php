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
  <title>Sobre - Parintins Peixe Regional</title>
  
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
    .main-nav a:hover, .main-nav a[data-page-link="sobre"] { color: var(--primary-cyan); }
    
    .user-area { font-size: 14px; color: var(--text-gray); display: flex; align-items: center; gap: 15px; }
    .btn-ghost-sm { color: var(--text-white); border: 1px solid var(--border-color); padding: 5px 15px; border-radius: 20px; text-decoration: none; transition: 0.3s; font-size: 12px;}
    .btn-ghost-sm:hover { border-color: var(--primary-cyan); color: var(--primary-cyan); }

    /* --- HERO SECTION --- */
    .hero-sobre {
        text-align: center;
        padding: 60px 20px;
        max-width: 800px;
        margin: 0 auto;
    }
    .titulo-grande { font-size: 42px; font-weight: 800; margin-bottom: 20px; background: linear-gradient(90deg, #fff, #29a8d1); -webkit-background-clip: text; -webkit-text-fill-color: transparent;}
    .subtitulo-grande { font-size: 18px; color: var(--text-gray); line-height: 1.6; }

    /* --- GRID DE CONTEÚDO --- */
    .conteudo-principal {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .historia-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: center;
        margin-bottom: 80px;
    }

    .historia-texto h2 { color: var(--primary-cyan); font-size: 28px; margin-bottom: 20px; border-left: 4px solid var(--primary-cyan); padding-left: 15px; }
    .historia-texto p { color: var(--text-gray); line-height: 1.8; margin-bottom: 20px; font-size: 16px; text-align: justify; }

    .historia-img img {
        width: 100%;
        border-radius: 12px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        border: 1px solid var(--border-color);
        transition: transform 0.3s;
    }
    .historia-img img:hover { transform: translateY(-5px); border-color: var(--primary-cyan); }

    /* --- CARDS DE VALORES --- */
    .valores-section { margin-bottom: 80px; }
    .valores-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
    }

    .valor-card {
        background: var(--card-bg);
        padding: 30px;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        text-align: center;
        transition: 0.3s;
    }
    .valor-card:hover { transform: translateY(-10px); background: #0e213a; border-color: var(--primary-cyan); }
    
    .valor-icon { font-size: 40px; margin-bottom: 20px; display: block; }
    .valor-card h3 { color: white; margin-bottom: 15px; font-size: 20px; }
    .valor-card p { color: var(--text-gray); font-size: 14px; line-height: 1.6; }

    /* --- FUTURO / ROADMAP --- */
    .futuro-container {
        background: rgba(41, 168, 209, 0.05);
        border-radius: 20px;
        padding: 50px;
        text-align: center;
        margin-bottom: 60px;
        border: 1px dashed var(--primary-cyan);
    }
    .futuro-container h2 { color: white; margin-bottom: 30px; font-size: 28px; }
    
    .roadmap-list {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
        list-style: none;
    }
    .roadmap-item {
        background: var(--card-bg);
        padding: 15px 25px;
        border-radius: 30px;
        color: var(--primary-cyan);
        font-weight: bold;
        border: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .roadmap-item span { font-size: 18px; }

    /* Footer */
    .footer { background: var(--card-bg); border-top: 1px solid var(--border-color); padding: 30px 0; margin-top: 60px; font-size: 13px; color: var(--text-gray); }
    .footer-content { max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; }
    .social-icons a { color: var(--text-gray); text-decoration: none; margin-left: 10px; font-size: 16px; }
    .social-icons a:hover { color: var(--primary-cyan); }

    /* Responsividade */
    @media (max-width: 768px) {
        .historia-grid { grid-template-columns: 1fr; }
        .titulo-grande { font-size: 32px; }
        .topbar-content { flex-direction: column; height: auto; padding: 15px; gap: 10px; }
        .topbar { height: auto; }
        .main-nav { flex-wrap: wrap; justify-content: center; }
        .historia-img { order: -1; margin-bottom: 20px; }
    }
  </style>
</head>
<body data-page="sobre">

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
            <a href="sobre.php" data-page-link="sobre" style="color: var(--primary-cyan);">Sobre</a>
            <a href="contato.php" data-page-link="contato">Contato</a>
        <?php else: ?>
            <a href="index.php" data-page-link="home">Início</a>
            <a href="peixes.php" data-page-link="peixes">Peixes</a>
            <a href="patrocinadores.php">Patrocinadores</a>
            <a href="sobre.php" data-page-link="sobre" style="color: var(--primary-cyan);">Sobre</a>
            <a href="contato.php" data-page-link="contato">Contato</a>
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

  <main>
    
    <!-- Hero Section -->
    <section class="hero-sobre">
      <h1 class="titulo-grande">Tecnologia e Tradição na Amazônia</h1>
      <p class="subtitulo-grande">
        O projeto <strong>Peixe Regional</strong> nasceu para conectar os pescadores artesanais de Parintins 
        diretamente à mesa do consumidor, valorizando nossa cultura e economia local.
      </p>
    </section>

    <div class="conteudo-principal">
      
      <!-- Bloco História -->
      <section class="historia-grid">
        <div class="historia-texto">
          <h2>Nosso Propósito</h2>
          <p>
            Parintins é conhecida mundialmente por sua cultura rica, mas sua verdadeira joia está nas águas do Rio Amazonas.
            Durante anos, vimos a dificuldade dos pescadores locais em gerenciar suas vendas e alcançar novos clientes de forma organizada.
          </p>
          <p>
            Criamos esta plataforma para modernizar o comércio de peixes como Tambaqui, Pirarucu e Jaraqui. 
            Nosso sistema permite que o vendedor tenha controle total do estoque e que o cliente saiba exatamente 
            o que está comprando, garantindo transparência e preço justo.
          </p>
        </div>
        <div class="historia-img">
          <!-- Imagem ilustrativa de Parintins/Barco -->
          <img src="img/unnamed.jpg" alt="Porto de Parintins">
        </div>
      </section>

      <!-- Bloco Valores -->
      <section class="valores-section">
        <div class="valores-grid">
          <div class="valor-card">
            <span class="valor-icon">🤝</span>
            <h3>Comércio Justo</h3>
            <p>Eliminamos intermediários desnecessários para que o lucro fique com quem realmente trabalha no rio.</p>
          </div>
          <div class="valor-card">
            <span class="valor-icon">🌿</span>
            <h3>Sustentabilidade</h3>
            <p>Incentivamos a pesca responsável, respeitando os períodos de defeso e as espécies regionais.</p>
          </div>
          <div class="valor-card">
            <span class="valor-icon">🚀</span>
            <h3>Inovação Simples</h3>
            <p>Uma interface fácil de usar, pensada para funcionar bem em qualquer celular, mesmo com internet lenta.</p>
          </div>
        </div>
      </section>

      <!-- Bloco Futuro -->
      <section class="futuro-container">
        <h2>O que vem por aí?</h2>
        <p style="color: #aab8c2; margin-bottom: 30px;">Estamos apenas começando. Veja as novidades que planejamos para as próximas atualizações:</p>
        
        <ul class="roadmap-list">
          <li class="roadmap-item"><span>🛵</span> Rastreamento de Entrega</li>
          <li class="roadmap-item"><span>💳</span> Pagamento Online via App</li>
          <li class="roadmap-item"><span>📊</span> Gráficos de Vendas Avançados</li>
          <li class="roadmap-item"><span>⭐</span> Sistema de Avaliação de Clientes</li>
        </ul>
      </section>

    </div>
  </main>

  <!-- RODAPÉ -->
  <footer class="footer">
    <div class="container footer-content">
      <div class="footer-left">
        <span>© 2025 Parintins Peixe Regional.</span>
      </div>

      <div class="footer-right">
        <div class="social-icons">
          <a href="#">Facebook</a>
          <a href="#">Instagram</a>
          <a href="#">WhatsApp</a>
        </div>
      </div>
    </div>
  </footer>

  <script src="script.js"></script>
</body>
</html>