<?php
session_start();

// Se não estiver logado, manda pro login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$nome = $_SESSION["user_nome"] ?? "Cliente";
$tipo = $_SESSION["user_tipo"] ?? "cliente"; // "cliente" ou "vendedor"

// se não for cliente, manda para o painel do vendedor
if ($tipo !== "cliente") {
    header("Location: index2.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Loja - Parintins Peixe Regional</title>
  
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
    }

    /* Navbar */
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
        width: 100%; max-width: 1400px; padding: 0 20px;
        display: flex; justify-content: space-between; align-items: center;
    }
    .logo { display: flex; align-items: center; gap: 10px; font-size: 20px; font-weight: 800; }
    .logo-text span { color: var(--text-white); }
    .logo-text strong { color: var(--primary-cyan); }
    
    .main-nav { display: flex; gap: 20px; }
    .main-nav a { 
        text-decoration: none; 
        color: var(--text-gray); 
        font-size: 14px; 
        transition: 0.3s; 
        padding-bottom: 3px;
    }
    .main-nav a:hover { color: var(--primary-cyan); }
    .main-nav a.active {
        color: var(--primary-cyan);
        border-bottom: 2px solid var(--primary-cyan);
    }
    
    .user-area { font-size: 14px; color: var(--text-gray); display: flex; align-items: center; gap: 15px; }
    .btn-ghost { color: var(--text-white); border: 1px solid var(--border-color); padding: 5px 15px; border-radius: 20px; text-decoration: none; transition: 0.3s; }
    .btn-ghost:hover { border-color: var(--primary-cyan); color: var(--primary-cyan); }

    /* Layout Principal */
    .tela-centro { padding: 40px 20px; max-width: 1400px; margin: 0 auto; }
    
    .header-pagina { margin-bottom: 30px; }
    .titulo-pagina { font-size: 32px; font-weight: 700; margin-bottom: 10px; }
    .subtitulo-pagina { color: var(--text-gray); font-size: 16px; }

    /* Grid Layout: Produtos (Esq) x Resumo (Dir) */
    .peixes-loja-layout {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 30px;
        align-items: start;
    }

    /* Grid dos Cards */
    .peixes-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 25px;
    }

    /* Card do Produto */
    .card-produto {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
        display: flex;
        flex-direction: column;
    }
    .card-produto:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        border-color: var(--primary-cyan);
    }
    
    .card-img { width: 100%; height: 180px; object-fit: cover; }
    .card-body { padding: 20px; flex: 1; display: flex; flex-direction: column; }
    
    .card-body h3 { font-size: 18px; margin-bottom: 5px; color: var(--text-white); }
    .preco-produto { color: var(--primary-cyan); font-weight: bold; font-size: 16px; margin-bottom: 10px; }
    .desc-produto { font-size: 13px; color: var(--text-gray); margin-bottom: 20px; line-height: 1.4; flex: 1; }

    /* Ações do Card (Input + Botão) */
    .produto-acao { display: flex; gap: 10px; align-items: flex-end; }
    
    .campo-kg { flex: 1; }
    .campo-kg label { display: block; font-size: 11px; color: var(--text-gray); margin-bottom: 4px; text-transform: uppercase; }
    .campo-kg input {
        width: 100%;
        background: var(--input-bg);
        border: 1px solid var(--border-color);
        color: white;
        padding: 10px;
        border-radius: 6px;
        outline: none;
        font-size: 14px;
    }
    .campo-kg input:focus { border-color: var(--primary-cyan); }

    .btn-add {
        background: var(--primary-cyan);
        color: white;
        border: none;
        padding: 0 20px;
        height: 42px;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.2s;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .btn-add:hover { background: var(--primary-hover); transform: translateY(-2px); }

    /* Sidebar / Resumo do Pedido */
    .resumo-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 25px;
        position: sticky;
        top: 90px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }

    .resumo-card h3 { font-size: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 15px; margin-bottom: 20px; }
    
    .pedido-totais p { display: flex; justify-content: space-between; margin-bottom: 10px; color: var(--text-gray); font-size: 14px; }
    .pedido-totais strong { color: var(--text-white); }
    .pedido-totais p:last-child { margin-top: 15px; padding-top: 15px; border-top: 1px dashed var(--border-color); font-size: 18px; color: var(--text-white); }
    .pedido-totais p:last-child strong { color: var(--primary-cyan); }

    .pedido-divisor { border: 0; border-top: 1px solid var(--border-color); margin: 20px 0; }
    
    h4 { font-size: 14px; text-transform: uppercase; color: var(--text-gray); margin-bottom: 15px; }

    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; font-size: 12px; color: var(--text-gray); margin-bottom: 5px; }
    .form-group input {
        width: 100%;
        background: var(--input-bg);
        border: 1px solid var(--border-color);
        color: white;
        padding: 12px;
        border-radius: 6px;
        outline: none;
    }
    .form-group input:focus { border-color: var(--primary-cyan); }

    .btn-full { width: 100%; margin-top: 10px; padding: 15px; font-size: 16px; text-transform: uppercase; }

    /* Footer */
    .footer { background: var(--card-bg); border-top: 1px solid var(--border-color); padding: 30px 0; margin-top: 60px; font-size: 13px; color: var(--text-gray); }
    .footer-content { max-width: 1400px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; }
    .social-icons a { color: var(--text-gray); text-decoration: none; margin-left: 10px; font-size: 16px; }
    .social-icons a:hover { color: var(--primary-cyan); }

    /* Responsividade */
    @media (max-width: 900px) {
        .peixes-loja-layout { grid-template-columns: 1fr; }
        .resumo-card { position: relative; top: 0; order: -1; margin-bottom: 30px; }
        .topbar-content { flex-direction: column; gap: 10px; height: auto; padding: 15px; }
        .topbar { height: auto; position: relative; }
        .main-nav { flex-wrap: wrap; justify-content: center; }
    }
  </style>
</head>
<body data-page="peixes">
  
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
        <a href="peixes.php" class="active">Peixes</a>
        <a href="patrocinadores.php">Patrocinadores</a>
        <a href="sobre.php">Sobre</a>
        <a href="contato.php">Contato</a>
      </nav>


      <div class="user-area">
        <span class="user-name">Olá, <strong><?= htmlspecialchars($nome) ?></strong></span>
        <a href="logout.php" class="btn-ghost">Sair</a>
      </div>
    </div>
  </header>

  <main class="tela-centro">
    
    <div class="header-pagina">
      <h1 class="titulo-pagina">Loja de peixes regionais</h1>
      <p class="subtitulo-pagina">Monte um pedido de peixes da região de Parintins.</p>
    </div>

    <div class="peixes-loja-layout">
        
        <!-- GRID DE PRODUTOS -->
        <div class="peixes-grid">
          
          <!-- Tamuatá -->
          <article class="card-produto" data-produto data-nome="Tamuatá" data-preco="14.90">
            <img src="img/peixe-tamuata.webp" alt="Tamuatá" class="card-img">
            <div class="card-body">
              <h3>Tamuatá</h3>
              <p class="preco-produto">R$ 14,90 / kg</p>
              <p class="desc-produto">Peixe de água doce muito comum na região, ideal para caldeirada.</p>
              <div class="produto-acao">
                <div class="campo-kg">
                  <label>Quantidade (Kg)</label>
                  <input type="number" min="0" step="0.1" data-kg placeholder="Ex: 2.0">
                </div>
                <button type="button" class="btn-add" data-add-produto>
                  🛒 Add
                </button>
              </div>
            </div>
          </article>

          <!-- Jaraqui -->
          <article class="card-produto" data-produto data-nome="Jaraqui" data-preco="12.50">
            <img src="img/peixe-jaraqui.jpg" alt="Jaraqui" class="card-img">
            <div class="card-body">
              <h3>Jaraqui</h3>
              <p class="preco-produto">R$ 12,50 / kg</p>
              <p class="desc-produto">Clássico nas feiras de Parintins, muito consumido frito.</p>
              <div class="produto-acao">
                <div class="campo-kg">
                  <label>Quantidade (Kg)</label>
                  <input type="number" min="0" step="0.1" data-kg placeholder="Ex: 3.5">
                </div>
                <button type="button" class="btn-add" data-add-produto>
                  🛒 Add
                </button>
              </div>
            </div>
          </article>

          <!-- Tucunaré -->
          <article class="card-produto" data-produto data-nome="Tucunaré" data-preco="22.90">
            <img src="img/peixe-tucunare.jpg" alt="Tucunaré" class="card-img">
            <div class="card-body">
              <h3>Tucunaré</h3>
              <p class="preco-produto">R$ 22,90 / kg</p>
              <p class="desc-produto">Muito apreciado em filés e grelhados, carne firme e saborosa.</p>
              <div class="produto-acao">
                <div class="campo-kg">
                  <label>Quantidade (Kg)</label>
                  <input type="number" min="0" step="0.1" data-kg placeholder="Ex: 1.2">
                </div>
                <button type="button" class="btn-add" data-add-produto>
                  🛒 Add
                </button>
              </div>
            </div>
          </article>

          <!-- Tambaqui -->
          <article class="card-produto" data-produto data-nome="Tambaqui" data-preco="18.90">
            <img src="img/peixe-tambaqui2.jpg" alt="Tambaqui" class="card-img">
            <div class="card-body">
              <h3>Tambaqui</h3>
              <p class="preco-produto">R$ 18,90 / kg</p>
              <p class="desc-produto">Um dos peixes mais tradicionais da Amazônia, ótimo para assar.</p>
              <div class="produto-acao">
                <div class="campo-kg">
                  <label>Quantidade (Kg)</label>
                  <input type="number" min="0" step="0.1" data-kg placeholder="Ex: 2.8">
                </div>
                <button type="button" class="btn-add" data-add-produto>
                  🛒 Add
                </button>
              </div>
            </div>
          </article>

          <!-- Surubim -->
          <article class="card-produto" data-produto data-nome="Surubim" data-preco="26.50">
            <img src="img/peixe-surubim.jpg" alt="Surubim" class="card-img">
            <div class="card-body">
              <h3>Surubim</h3>
              <p class="preco-produto">R$ 26,50 / kg</p>
              <p class="desc-produto">Peixe de carne nobre, muito usado em moquecas e grelhados.</p>
              <div class="produto-acao">
                <div class="campo-kg">
                  <label>Quantidade (Kg)</label>
                  <input type="number" min="0" step="0.1" data-kg placeholder="Ex: 1.5">
                </div>
                <button type="button" class="btn-add" data-add-produto>
                  🛒 Add
                </button>
              </div>
            </div>
          </article>

          <!-- Pirarucu -->
          <article class="card-produto" data-produto data-nome="Pirarucu" data-preco="32.00">
            <img src="img/peixe-pirarucu.jpg" alt="Pirarucu" class="card-img">
            <div class="card-body">
              <h3>Pirarucu</h3>
              <p class="preco-produto">R$ 32,00 / kg</p>
              <p class="desc-produto">Conhecido como o gigante da Amazônia, geralmente vendido em postas.</p>
              <div class="produto-acao">
                <div class="campo-kg">
                  <label>Quantidade (Kg)</label>
                  <input type="number" min="0" step="0.1" data-kg placeholder="Ex: 4.0">
                </div>
                <button type="button" class="btn-add" data-add-produto>
                  🛒 Add
                </button>
              </div>
            </div>
          </article>
        </div>

        <!-- RESUMO / CARRINHO (STICKY) -->
        <aside class="resumo-card">
          <h3>Resumo do pedido</h3>

          <ul id="listaPedido" style="list-style: none; padding-left:0; margin-bottom: 20px; color: var(--text-gray); font-size: 14px;">
             <li style="font-style: italic;">Seu carrinho está vazio.</li>
          </ul>

          <div class="pedido-totais">
            <p>Total em kg: <strong id="pedidoKg">0,00 kg</strong></p>
            <p>Total em peixes: <strong id="pedidoQtd">0 itens</strong></p>
            <p>Total a pagar: <strong id="pedidoTotal">R$ 0,00</strong></p>
          </div>

          <hr class="pedido-divisor">

          <h4>Dados para entrega</h4>
          
          <div class="form-group">
            <label for="nomeEntrega">Nome do cliente</label>
            <input type="text" id="nomeEntrega" placeholder="Seu nome">
          </div>
          <div class="form-group">
            <label for="bairroEntrega">Bairro</label>
            <input type="text" id="bairroEntrega" placeholder="Ex: Francesa, Centro...">
          </div>

          <button type="button" class="btn-add btn-full" id="btnFinalizarPedido" style="justify-content: center;">
            Finalizar pedido
          </button>
        </aside>

    </div>
  </main>

  <!-- RODAPÉ -->
  <footer class="footer">
    <div class="footer-content">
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

  <!-- JS mantém o carrinho funcionando -->
  <script src="script.js"></script>
</body>
</html>
