<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$nome = $_SESSION["user_nome"] ?? "Vendedor";
$tipo = $_SESSION["user_tipo"] ?? "cliente";

// somente vendedor pode acessar o controle de vendas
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
  <title>Controle de Vendas - Parintins Peixe Regional</title>
  
  <!-- Importando Chart.js (Gráficos) e html2pdf (PDF) -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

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
        --danger: #ff5555;
        --success: #50fa7b;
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
        width: 100%; max-width: 1400px; padding: 0 20px;
        display: flex; justify-content: space-between; align-items: center;
    }
    .logo { display: flex; align-items: center; gap: 10px; font-size: 20px; font-weight: 800; }
    .logo-text span { color: var(--text-white); }
    .logo-text strong { color: var(--primary-cyan); }
    
    .main-nav { display: flex; gap: 20px; }
    .main-nav a { text-decoration: none; color: var(--text-gray); font-size: 14px; transition: 0.3s; }
    .main-nav a:hover, .main-nav a[data-page-link="controle"] { color: var(--primary-cyan); }
    
    .user-area { font-size: 14px; color: var(--text-gray); display: flex; align-items: center; gap: 15px; }
    .btn-ghost-sm { color: var(--text-white); border: 1px solid var(--border-color); padding: 5px 15px; border-radius: 20px; text-decoration: none; transition: 0.3s; font-size: 12px;}
    .btn-ghost-sm:hover { border-color: var(--primary-cyan); color: var(--primary-cyan); }

    /* --- LAYOUT PRINCIPAL --- */
    .tela-centro { padding: 40px 20px; max-width: 1400px; margin: 0 auto; }
    
    .cabecalho-pagina { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .titulo-pagina { font-size: 32px; font-weight: 700; margin-bottom: 5px; color: white; }
    .subtitulo-pagina { color: var(--text-gray); font-size: 16px; }

    .btn-action {
        background: var(--primary-cyan);
        color: white;
        text-decoration: none;
        padding: 12px 25px;
        border-radius: 6px;
        font-weight: bold;
        transition: 0.3s;
        box-shadow: 0 4px 15px rgba(41, 168, 209, 0.3);
        border: none; cursor: pointer; font-size: 14px;
        display: inline-block;
    }
    .btn-action:hover { background: var(--primary-hover); transform: translateY(-2px); }

    .btn-pdf {
        background: #e74c3c; /* Vermelho PDF */
        width: 100%; margin-top: 15px;
        color: white;
    }
    .btn-pdf:hover { background: #c0392b; }

    /* GRID CONTROLE */
    .controle-layout {
        display: grid;
        grid-template-columns: 280px 1fr; /* Sidebar fixa, Conteúdo flexível */
        gap: 30px;
        align-items: start;
    }

    /* Conteúdo da Direita (Gráfico + Tabela) */
    .content-column {
        display: flex;
        flex-direction: column;
        gap: 30px;
    }

    /* Sidebar / Resumo */
    .resumo-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 25px;
        position: sticky;
        top: 90px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }
    .resumo-card h3 { color: white; margin-bottom: 20px; font-size: 18px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px; }

    .stat-item { margin-bottom: 20px; }
    .stat-label { font-size: 12px; color: var(--text-gray); text-transform: uppercase; display: block; margin-bottom: 5px; }
    .stat-value { font-size: 24px; font-weight: 800; color: white; display: block; }
    .stat-value.money { color: var(--primary-cyan); }
    .stat-value.weight { color: #f1fa8c; } 

    .resumo-note { font-size: 12px; color: var(--text-gray); margin-top: 20px; line-height: 1.4; border-top: 1px dashed var(--border-color); padding-top: 10px; }

    .btn-danger-outline {
        width: 100%; background: transparent; border: 1px solid var(--danger); color: var(--danger); padding: 10px; border-radius: 6px; margin-top: 10px; cursor: pointer; transition: 0.3s; font-size: 13px;
    }
    .btn-danger-outline:hover { background: var(--danger); color: white; }

    /* Gráfico Card */
    .grafico-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    .grafico-header { font-weight: bold; color: var(--text-white); margin-bottom: 15px; font-size: 16px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;}
    .grafico-wrapper { height: 300px; width: 100%; }

    /* Tabela Card */
    .tabela-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .tabela-header {
        padding: 20px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; background: rgba(0,0,0,0.2);
    }
    .tabela-header span { font-weight: bold; color: var(--text-white); font-size: 16px; }

    .tabela-wrapper { width: 100%; overflow-x: auto; }

    table { width: 100%; border-collapse: collapse; min-width: 800px; }
    th { background: #0f2440; color: var(--text-gray); font-size: 12px; text-transform: uppercase; text-align: left; padding: 15px; font-weight: 600; white-space: nowrap; }
    td { padding: 15px; border-bottom: 1px solid var(--border-color); color: var(--text-white); font-size: 14px; vertical-align: middle; }
    tbody tr:nth-child(even) { background-color: rgba(255,255,255,0.02); }
    tbody tr:hover { background-color: rgba(41, 168, 209, 0.05); }
    td strong { font-weight: 600; }
    .col-price { color: var(--primary-cyan); font-weight: bold; }
    .col-kg { color: #f1fa8c; }
    
    /* Footer */
    .footer { background: var(--card-bg); border-top: 1px solid var(--border-color); padding: 30px 0; margin-top: 60px; font-size: 13px; color: var(--text-gray); }
    .footer-content { max-width: 1400px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; }
    .social-icons a { color: var(--text-gray); text-decoration: none; margin-left: 10px; font-size: 16px; }
    .social-icons a:hover { color: var(--primary-cyan); }

    /* Responsividade */
    @media (max-width: 900px) {
        .controle-layout { grid-template-columns: 1fr; }
        .resumo-card { position: static; margin-bottom: 30px; display: grid; grid-template-columns: 1fr 1fr; gap: 15px; align-items: start; }
        .resumo-card h3, .resumo-note, .btn-danger-outline, .btn-pdf { grid-column: 1 / -1; }
        .topbar-content { flex-direction: column; gap: 10px; height: auto; padding: 15px; }
        .topbar { height: auto; }
        .main-nav { flex-wrap: wrap; justify-content: center; }
    }
  </style>
</head>
<body data-page="controle">
  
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
        <a href="index2.php" data-page-link="home">Início</a>
        <a href="cadastro.php" data-page-link="cadastro">Cadastro</a>
        <a href="controle.php" data-page-link="controle" style="color: var(--primary-cyan);">Controle</a>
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
        <h1 class="titulo-pagina">Painel de Controle</h1>
        <p class="subtitulo-pagina">Gestão completa de vendas e fluxo de caixa.</p>
      </div>
      <a href="cadastro.php" class="btn-action">+ Nova Venda</a>
    </div>

    <!-- ID para o PDF pegar tudo isso -->
    <div class="controle-layout" id="areaRelatorio">
      
      <!-- SIDEBAR: MÉTRICAS -->
      <aside class="resumo-card" data-html2canvas-ignore="false">
        <h3>Resumo Financeiro</h3>
        
        <div class="stat-item">
          <span class="stat-label">Faturamento Total</span>
          <span class="stat-value money" id="totalVendas">R$ 0,00</span>
        </div>

        <div class="stat-item">
          <span class="stat-label">Peso Total Vendido</span>
          <span class="stat-value weight" id="totalKg">0,00 kg</span>
        </div>

        <div class="stat-item">
          <span class="stat-label">Vendas Realizadas</span>
          <span class="stat-value" id="totalItens">0</span>
        </div>

        <p class="resumo-note">
          Valores calculados com base nos registros visíveis na tabela.
        </p>
        
        <!-- Botões (escondidos no PDF com atributo data-html2canvas-ignore) -->
        <button id="btnExportarPDF" class="btn-action btn-pdf" data-html2canvas-ignore="true">
          📄 Exportar Relatório PDF
        </button>

        <button id="btnLimparTabela" class="btn-danger-outline" data-html2canvas-ignore="true">
          🗑️ Limpar Histórico
        </button>
      </aside>

      <!-- COLUNA DA DIREITA: GRÁFICO + TABELA -->
      <div class="content-column">
          
          <!-- NOVO: GRÁFICO -->
          <div class="grafico-card">
            <div class="grafico-header">📊 Saídas por Espécie (Kg)</div>
            <div class="grafico-wrapper">
                <canvas id="graficoPeixes"></canvas>
            </div>
          </div>

          <!-- TABELA -->
          <div class="tabela-card">
            <div class="tabela-header">
              <span>📋 Detalhamento das Vendas</span>
            </div>
            
            <div class="tabela-wrapper">
              <table id="tabelaVendas">
                <thead>
                  <tr>
                    <th>Data</th>
                    <th>Cliente</th>
                    <th>Peixe</th>
                    <th>Kg</th>
                    <th>Preço/Kg</th>
                    <th>Desconto</th>
                    <th>Total</th>
                    <th>Pagamento</th>
                    <th>Obs</th>
                  </tr>
                </thead>
                <tbody id="tbodyVendas">
                  <!-- JS preenche aqui -->
                </tbody>
              </table>
            </div>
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

  <!-- SCRIPT PARA O GRÁFICO E PDF -->
  <script>
    // --- 1. CONFIGURAÇÃO DO GRÁFICO (Chart.js) ---
    let myChart = null;

    function atualizarGrafico() {
        // Pega todos os itens da tabela para calcular
        const linhas = document.querySelectorAll('#tbodyVendas tr');
        const dadosPeixes = {};

        linhas.forEach(linha => {
            const cols = linha.querySelectorAll('td');
            if (cols.length > 0) {
                const especie = cols[2].textContent.trim(); // Coluna do Peixe
                const pesoTxt = cols[3].textContent.replace('kg', '').replace(',', '.').trim(); // Coluna Kg
                const peso = parseFloat(pesoTxt) || 0;

                if (dadosPeixes[especie]) {
                    dadosPeixes[especie] += peso;
                } else {
                    dadosPeixes[especie] = peso;
                }
            }
        });

        // Prepara dados para o Chart.js
        const labels = Object.keys(dadosPeixes);
        const dataValues = Object.values(dadosPeixes);

        const ctx = document.getElementById('graficoPeixes').getContext('2d');

        // Se o gráfico já existe, destrói para criar o novo
        if (myChart) {
            myChart.destroy();
        }

        // Cria o gráfico
        myChart = new Chart(ctx, {
            type: 'bar', // Tipo barra
            data: {
                labels: labels.length > 0 ? labels : ['Sem dados'],
                datasets: [{
                    label: 'Peso Vendido (Kg)',
                    data: dataValues.length > 0 ? dataValues : [0],
                    backgroundColor: '#29a8d1', // Cor Ciano do seu tema
                    borderColor: '#228bac',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { color: '#fff' } } // Legenda branca
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#1f3a52' }, // Linhas da grade escuras
                        ticks: { color: '#aab8c2' }
                    },
                    x: {
                        grid: { color: '#1f3a52' },
                        ticks: { color: '#aab8c2' }
                    }
                }
            }
        });
    }

    // --- 2. CONFIGURAÇÃO DO PDF (html2pdf) ---
    document.getElementById('btnExportarPDF').addEventListener('click', function() {
        const elemento = document.getElementById('areaRelatorio');
        
        // Opções do PDF
        const opt = {
            margin:       0.5,
            filename:     'Relatorio_Vendas_Peixe.pdf',
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  { scale: 2, backgroundColor: '#0b1a2e' }, // Fundo azul do tema
            jsPDF:        { unit: 'in', format: 'letter', orientation: 'landscape' } // Paisagem para caber a tabela
        };

        // Gerar
        html2pdf().set(opt).from(elemento).save();
    });

    // --- 3. INICIALIZAÇÃO ---
    // Monitora mudanças na tabela para atualizar o gráfico automaticamente
    // (Caso seu script.js preencha a tabela via AJAX ou LocalStorage)
    const targetNode = document.getElementById('tbodyVendas');
    const configObserver = { childList: true, subtree: true };

    const observer = new MutationObserver((mutationsList, observer) => {
        atualizarGrafico();
    });

    // Inicia observador
    if(targetNode) {
        observer.observe(targetNode, configObserver);
        // Chama uma vez para garantir
        setTimeout(atualizarGrafico, 500); 
    }

  </script>
</body>
</html>