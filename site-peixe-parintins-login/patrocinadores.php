<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Patrocinadores - Parintins Peixe Regional</title>
  
  <style>
    /* --- CSS (Tema Dark Ocean) --- */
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
        background: var(--card-bg); height: 70px; display: flex; align-items: center; justify-content: center;
        border-bottom: 1px solid var(--border-color); position: sticky; top: 0; z-index: 1000;
        box-shadow: 0 4px 20px rgba(0,0,0,0.4);
    }
    .topbar-content {
        width: 100%; max-width: 1200px; padding: 0 20px; display: flex; justify-content: space-between; align-items: center;
    }
    .logo { display: flex; align-items: center; gap: 10px; font-size: 20px; font-weight: 800; }
    .logo-text span { color: var(--text-white); }
    .logo-text strong { color: var(--primary-cyan); }
    
    .main-nav { display: flex; gap: 20px; }
    .main-nav a { text-decoration: none; color: var(--text-gray); font-size: 14px; transition: 0.3s; }
    .main-nav a:hover, .main-nav a[data-page-link="patrocinadores"] { color: var(--primary-cyan); }
    
    .user-area { font-size: 14px; color: var(--text-gray); display: flex; align-items: center; gap: 15px; }
    .btn-ghost-sm { color: var(--text-white); border: 1px solid var(--border-color); padding: 5px 15px; border-radius: 20px; text-decoration: none; transition: 0.3s; font-size: 12px;}
    .btn-ghost-sm:hover { border-color: var(--primary-cyan); color: var(--primary-cyan); }

    /* --- LAYOUT PRINCIPAL --- */
    .tela-centro { padding: 40px 20px; max-width: 1200px; margin: 0 auto; width: 100%; flex: 1; }
    
    .header-pagina { text-align: center; margin-bottom: 50px; }
    .titulo-pagina { font-size: 36px; font-weight: 700; margin-bottom: 10px; color: white; }
    .subtitulo-pagina { color: var(--text-gray); font-size: 16px; max-width: 600px; margin: 0 auto; }

    /* --- GRID DE PATROCINADORES (FOTOS GRANDES) --- */
    .sponsors-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 30px;
        margin-bottom: 60px;
    }

    .sponsor-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 16px; /* Borda mais arredondada */
        overflow: hidden;
        transition: transform 0.3s, border-color 0.3s;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        position: relative;
    }

    .sponsor-card:hover {
        transform: translateY(-8px);
        border-color: var(--primary-cyan);
        box-shadow: 0 15px 40px rgba(41, 168, 209, 0.2);
    }

    /* Área da Imagem (Full Cover) */
    .sponsor-img-container {
        width: 100%;
        height: 350px; /* Altura maior para mostrar bem as fotos */
        background-color: #000;
        position: relative;
        overflow: hidden;
    }

    .sponsor-img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Faz a foto preencher tudo sem distorcer */
        transition: transform 0.5s;
    }
    
    /* Efeito de zoom na foto ao passar o mouse */
    .sponsor-card:hover img { transform: scale(1.1); opacity: 0.9; }

    .sponsor-info { 
        padding: 20px; 
        width: 100%; 
        background: linear-gradient(to top, var(--card-bg) 80%, transparent);
        position: relative;
        z-index: 2;
        margin-top: -40px; /* Sobe um pouco sobre a foto */
    }
    
    .sponsor-tag {
        background-color: var(--primary-cyan);
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        text-transform: uppercase;
        display: inline-block;
        margin-bottom: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    .sponsor-name { font-size: 20px; font-weight: bold; color: var(--text-white); margin-bottom: 5px; }
    .sponsor-desc { font-size: 14px; color: var(--text-gray); }

    /* Footer */
    .footer { background: var(--card-bg); border-top: 1px solid var(--border-color); padding: 30px 0; margin-top: auto; font-size: 13px; color: var(--text-gray); }
    .footer-content { max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; }
    .social-icons a { color: var(--text-gray); text-decoration: none; margin-left: 10px; font-size: 16px; }
    .social-icons a:hover { color: var(--primary-cyan); }

    @media (max-width: 768px) {
        .topbar-content { flex-direction: column; height: auto; padding: 15px; gap: 10px; }
        .topbar { height: auto; }
        .main-nav { flex-wrap: wrap; justify-content: center; }
    }
  </style>
</head>
<body data-page="patrocinadores">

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
        <a href="index.php">Início</a>
        <!-- Lógica para mostrar link certo -->
        <?php if (isset($_SESSION['user_tipo']) && $_SESSION['user_tipo'] == 'cliente'): ?>
            <a href="peixes.php">Peixes</a>
        <?php endif; ?>
        <?php if (isset($_SESSION['user_tipo']) && $_SESSION['user_tipo'] == 'vendedor'): ?>
            <a href="cadastro.php">Cadastro</a>
            <a href="controle.php">Controle</a>
        <?php endif; ?>
        <a href="patrocinadores.php" style="color: var(--primary-cyan);">Patrocinadores</a>
        <a href="sobre.php">Sobre</a>
        <a href="contato.php">Contato</a>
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
      <h1 class="titulo-pagina">Hall dos Parceiros</h1>
      <p class="subtitulo-pagina">Conheça quem acredita e investe no futuro do Peixe Regional.</p>
    </div>

    <!-- GRID DE FOTOS -->
    <div class="sponsors-grid">
        
        <!-- CARD 1: TIGER -->
        <div class="sponsor-card">
            <div class="sponsor-img-container">
                <!-- Salve a imagem do tigre como tiger.jpg na pasta img -->
                <img src="img/t.jpg" alt="Peixe App Tiger">
            </div>
            <div class="sponsor-info">
                <span class="sponsor-tag">Mascote Oficial</span>
                <div class="sponsor-name">Peixe Tiger</div>
                <div class="sponsor-desc">Trazendo sorte e prosperidade para nossos pescadores.</div>
            </div>
        </div>

        <!-- CARD 2: CHARLES DO BRONX -->
        <div class="sponsor-card">
            <div class="sponsor-img-container">
                <!-- Salve a imagem do lutador como charles.jpg -->
                <img src="img/c.jpg" alt="Charles do Bronx">
            </div>
            <div class="sponsor-info">
                <span class="sponsor-tag">Embaixador Global</span>
                <div class="sponsor-name">Charles do Bronx</div>
                <div class="sponsor-desc">Campeão do UFC e defensor da fauna amazônica.</div>
            </div>
        </div>

        <!-- CARD 3: EMBAIXADOR 1 -->
        <div class="sponsor-card">
            <div class="sponsor-img-container">
                <!-- Salve a imagem do rapaz sério como embaixador1.jpg -->
                <img src="img/o.jpg" alt="Parceiro Oficial">
            </div>
            <div class="sponsor-info">
                <span class="sponsor-tag">Parceiro</span>
                <div class="sponsor-name">Loid - O Homen do quase gol</div>
                <div class="sponsor-desc">Apoiando o comércio local e a cultura de Parintins.</div>
            </div>
        </div>

        <!-- CARD 4: EMBAIXADOR 2 -->
        <div class="sponsor-card">
            <div class="sponsor-img-container">
                <!-- Salve a imagem do rapaz apontando como embaixador2.jpg -->
                <img src="img/h.jpg" alt="Pesca Fácil">
            </div>
            <div class="sponsor-info">
                <span class="sponsor-tag">Apoio Técnico</span>
                <div class="sponsor-name">Hytalo Santos</div>
                <div class="sponsor-desc">Soluções rápidas para quem vive da pesca.</div>
            </div>
        </div>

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