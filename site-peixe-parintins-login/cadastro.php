<?php
session_start();

// 1. Verifica se está logado
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// 2. Pega os dados da sessão
$nome = $_SESSION["user_nome"] ?? "Usuário";
$tipo = $_SESSION["user_tipo"] ?? "cliente";

// 3. SEGURANÇA: Somente VENDEDOR pode acessar esta tela.
// Se for cliente, manda de volta para o início.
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
  <title>Cadastro de Venda - Parintins Peixe Regional</title>
  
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
    .main-nav a:hover, .main-nav a[data-page-link="cadastro"] { color: var(--primary-cyan); }
    
    .user-area { font-size: 14px; color: var(--text-gray); display: flex; align-items: center; gap: 15px; }
    .btn-ghost-sm { color: var(--text-white); border: 1px solid var(--border-color); padding: 5px 15px; border-radius: 20px; text-decoration: none; transition: 0.3s; font-size: 12px;}
    .btn-ghost-sm:hover { border-color: var(--primary-cyan); color: var(--primary-cyan); }

    /* --- LAYOUT PRINCIPAL --- */
    .tela-centro { padding: 40px 20px; max-width: 1200px; margin: 0 auto; width: 100%; flex: 1; }
    
    .cabecalho-pagina { display: flex; justify-content: space-between; align-items: end; margin-bottom: 30px; border-bottom: 1px solid var(--border-color); padding-bottom: 20px; }
    .titulo-pagina { font-size: 32px; font-weight: 700; margin-bottom: 5px; color: white; }
    .subtitulo-pagina { color: var(--text-gray); font-size: 16px; }

    .btn-ghost {
        background: transparent;
        color: var(--primary-cyan);
        border: 1px solid var(--primary-cyan);
        padding: 10px 20px;
        border-radius: 6px;
        text-decoration: none;
        transition: 0.3s;
    }
    .btn-ghost:hover { background: rgba(41, 168, 209, 0.1); }

    /* GRID DO FORMULÁRIO */
    .cadastro-layout {
        display: grid;
        grid-template-columns: 1fr 300px; /* Formulário largo, Sidebar estreita */
        gap: 30px;
        align-items: start;
    }

    /* Estilo do Card do Formulário */
    .form-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }

    /* Organização interna do form */
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr; /* 2 colunas por padrão */
        gap: 20px;
        margin-bottom: 20px;
    }

    .form-group { display: flex; flex-direction: column; }
    .form-group label { font-size: 12px; color: var(--text-gray); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; }
    
    /* Inputs Estilizados */
    input, select, textarea {
        background: var(--input-bg);
        border: 1px solid var(--border-color);
        color: white;
        padding: 14px;
        border-radius: 6px;
        outline: none;
        font-size: 14px;
        transition: 0.3s;
        width: 100%;
    }
    
    /* Hack para o ícone de calendário ficar branco em navegadores modernos */
    input[type="date"] { color-scheme: dark; }

    input:focus, select:focus, textarea:focus {
        border-color: var(--primary-cyan);
        box-shadow: 0 0 0 2px rgba(41, 168, 209, 0.1);
    }

    /* Botões de Ação */
    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid var(--border-color);
    }

    .btn-primary {
        background: var(--primary-cyan);
        color: white;
        border: none;
        padding: 14px 25px;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
        flex: 1;
        font-size: 16px;
        text-transform: uppercase;
    }
    .btn-primary:hover { background: var(--primary-hover); transform: translateY(-2px); }

    .btn-reset {
        background: transparent;
        color: var(--text-gray);
        border: 1px solid var(--border-color);
        padding: 14px 25px;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.3s;
    }
    .btn-reset:hover { border-color: #ff5555; color: #ff5555; }

    /* Sidebar / Dicas */
    .resumo-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 25px;
        position: sticky;
        top: 90px;
    }
    .resumo-card h3 { color: var(--primary-cyan); margin-bottom: 15px; font-size: 18px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px; }
    .lista-passo { padding-left: 20px; color: var(--text-gray); line-height: 1.6; font-size: 14px; }
    .lista-passo li { margin-bottom: 10px; }

    /* Footer */
    .footer { background: var(--card-bg); border-top: 1px solid var(--border-color); padding: 30px 0; margin-top: auto; font-size: 13px; color: var(--text-gray); }
    .footer-content { max-width: 1200px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; }
    .social-icons a { color: var(--text-gray); text-decoration: none; margin-left: 10px; font-size: 16px; }
    .social-icons a:hover { color: var(--primary-cyan); }

    /* Responsividade */
    @media (max-width: 768px) {
        .cadastro-layout { grid-template-columns: 1fr; }
        .form-row { grid-template-columns: 1fr; gap: 15px; }
        .cabecalho-pagina { flex-direction: column; align-items: flex-start; gap: 15px; }
        .resumo-card { order: -1; margin-bottom: 20px; position: static; }
        .topbar-content { flex-direction: column; gap: 10px; height: auto; padding: 15px; }
        .topbar { height: auto; }
        .main-nav { flex-wrap: wrap; justify-content: center; }
    }
  </style>
</head>
<body data-page="cadastro">
  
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
        <!-- Corrigi para index.php pois é a home padrão -->
        <a href="index.php" data-page-link="home">Início</a>
        <a href="cadastro.php" data-page-link="cadastro" style="color: var(--primary-cyan);">Cadastro</a>
        <a href="controle.php" data-page-link="controle">Controle</a>
        <a href="patrocinadores.php">Patrocinadores</a>
        <a href="sobre.php" data-page-link="sobre">Sobre</a>
        <a href="contato.php" data-page-link="contato">Contato</a>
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
    
    <div class="cabecalho-pagina">
      <div>
        <h1 class="titulo-pagina">Cadastro de venda</h1>
        <p class="subtitulo-pagina">Registre as informações da venda para controle de estoque.</p>
      </div>
      <a href="controle.php" class="btn-ghost">Ver Histórico de Controle &rarr;</a>
    </div>

    <div class="cadastro-layout">
      
      <!-- FORMULÁRIO PRINCIPAL -->
      <form id="formVenda" class="form-card">
        
        <!-- Grupo: Cliente -->
        <h4 style="color:white; margin-bottom:15px; border-bottom:1px solid #1f3a52; padding-bottom:5px;">Dados do Cliente</h4>
        <div class="form-row">
          <div class="form-group">
            <label for="cliente">Nome do cliente</label>
            <input type="text" id="cliente" required placeholder="Ex: Dona Maria da Francesa" />
          </div>

          <div class="form-group">
            <label for="telefone">Telefone / WhatsApp</label>
            <input type="tel" id="telefone" placeholder="(92) 9 9999-9999" />
          </div>
        </div>

        <!-- Grupo: Peixe -->
        <h4 style="color:white; margin-bottom:15px; border-bottom:1px solid #1f3a52; padding-bottom:5px; margin-top:10px;">Detalhes do Produto</h4>
        <div class="form-row">
          <div class="form-group">
            <label for="especie">Espécie do peixe</label>
            <select id="especie" required>
              <option value="">Selecione...</option>
              <option value="Tambaqui">Tambaqui</option>
              <option value="Pirarucu">Pirarucu</option>
              <option value="Jaraqui">Jaraqui</option>
              <option value="Curimatã">Curimatã</option>
              <option value="Outros">Outros</option>
            </select>
          </div>

          <!-- Input condicional -->
          <div class="form-group" id="grupoEspecieOutro" style="display:none">
            <label for="especieOutro">Qual outro peixe?</label>
            <input type="text" id="especieOutro" placeholder="Digite o nome..." />
          </div>

          <div class="form-group">
            <label for="peso">Peso (kg)</label>
            <input type="number" id="peso" step="0.01" min="0" required placeholder="Ex: 5.5" />
          </div>

          <div class="form-group">
            <label for="precoKg">Preço por kg (R$)</label>
            <input type="number" id="precoKg" step="0.01" min="0" required placeholder="Ex: 15,00" />
          </div>
        </div>

        <!-- Grupo: Pagamento -->
        <h4 style="color:white; margin-bottom:15px; border-bottom:1px solid #1f3a52; padding-bottom:5px; margin-top:10px;">Pagamento</h4>
        <div class="form-row">
          <div class="form-group">
            <label for="desconto">Desconto (R$) <small style="opacity:0.6">*Opcional</small></label>
            <input type="number" id="desconto" step="0.01" min="0" placeholder="Ex: 5,00" />
          </div>

          <div class="form-group">
            <label for="dataVenda">Data da venda</label>
            <input type="date" id="dataVenda" required />
          </div>

          <div class="form-group">
            <label for="pagamento">Forma de pagamento</label>
            <select id="pagamento">
              <option value="Dinheiro">Dinheiro</option>
              <option value="Pix">Pix</option>
              <option value="Cartão">Cartão</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label for="observacoes">Observações</label>
          <textarea id="observacoes" rows="3" placeholder="Ex: Peixe tratado, entrega na orla, etc."></textarea>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn-primary">💾 Salvar venda</button>
          <button type="reset" class="btn-reset">Limpar</button>
        </div>

        <p class="form-hint" style="margin-top:10px; color: var(--primary-cyan); font-size:13px;"></p>
      </form>

      <!-- BARRA LATERAL (DICAS) -->
      <aside class="resumo-card">
        <h3>💡 Dicas de Cadastro</h3>
        <ol class="lista-passo">
          <li><strong>Nome do Cliente:</strong> Use nomes fáceis de lembrar (ex: João do Barco).</li>
          <li><strong>Espécie:</strong> Se não estiver na lista, escolha "Outros" e especifique.</li>
          <li><strong>Preço:</strong> Use ponto ou vírgula para centavos.</li>
          <li><strong>Data:</strong> O sistema salva a hora automaticamente no banco de dados.</li>
        </ol>
        <hr style="border:0; border-top:1px dashed #1f3a52; margin:20px 0;">
        <p style="font-size:12px; color:#666;">Precisa editar uma venda anterior? Vá para a tela de Controle.</p>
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