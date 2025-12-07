// Destaca o link da página atual no menu
(function () {
  const page = document.body.dataset.page;
  const links = document.querySelectorAll(".main-nav a[data-page-link]");
  links.forEach((link) => {
    if (link.dataset.pageLink === page) {
      link.classList.add("active");
    }
  });
})();

// Peixe ASCII seguindo o cursor (somente se existir o elemento)
(function () {
  const fish = document.getElementById("asciiFish");
  if (!fish) return;

  window.addEventListener("mousemove", (e) => {
    const x = e.clientX;
    const y = e.clientY;
    fish.style.transform = `translate(${x}px, ${y}px)`;
  });
})();

// -------- INTEGRAÇÃO COM BACKEND PHP + MYSQL --------
const API_BASE = "api";

// Página Cadastro: enviar venda para o backend
(function () {
  const form = document.getElementById("formVenda");
  if (!form) return;

  const especieSelect = document.getElementById("especie");
  const grupoOutro = document.getElementById("grupoEspecieOutro");
  const inputOutro = document.getElementById("especieOutro");

  // Mostrar/ocultar o campo "Outro peixe"
  if (especieSelect && grupoOutro) {
    especieSelect.addEventListener("change", () => {
      if (especieSelect.value === "Outros") {
        grupoOutro.style.display = "flex";
      } else {
        grupoOutro.style.display = "none";
        if (inputOutro) inputOutro.value = "";
      }
    });
  }

  form.addEventListener("submit", async (event) => {
    event.preventDefault();

    const cliente = document.getElementById("cliente").value.trim();
    const telefone = document.getElementById("telefone").value.trim();
    let especie = especieSelect ? especieSelect.value : "";
    const peso = parseFloat(document.getElementById("peso").value.replace(",", "."));
    const precoKg = parseFloat(document.getElementById("precoKg").value.replace(",", "."));
    const descontoInput = document.getElementById("desconto").value;
    const desconto = descontoInput ? parseFloat(descontoInput.replace(",", ".")) : 0;
    const dataVenda = document.getElementById("dataVenda").value;
    const pagamento = document.getElementById("pagamento").value;
    const observacoes = document.getElementById("observacoes").value.trim();

    if (especie === "Outros" && inputOutro) {
      const outroNome = inputOutro.value.trim();
      if (!outroNome) {
        alert("Você escolheu 'Outros'. Digite o nome do peixe no campo 'Outro peixe'.");
        inputOutro.focus();
        return;
      }
      especie = outroNome;
    }

    if (!cliente || !especie || isNaN(peso) || isNaN(precoKg) || !dataVenda) {
      alert("Preencha os campos obrigatórios corretamente.");
      return;
    }

    const totalBruto = peso * precoKg;
    const descontoFinal = isNaN(desconto) ? 0 : Math.max(0, desconto);
    const totalFinal = Math.max(0, totalBruto - descontoFinal);

    const payload = {
      cliente,
      telefone,
      especie,
      peso,
      precoKg,
      desconto: descontoFinal,
      dataVenda,
      pagamento,
      observacoes,
      totalFinal,
    };

    try {
      const resp = await fetch(`${API_BASE}/salvar_venda.php`, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(payload),
      });

      const data = await resp.json();
      if (!resp.ok || !data.ok) {
        console.error(data);
        alert("Erro ao salvar venda no servidor.");
        return;
      }

      alert("Venda salva no banco com sucesso!");
      form.reset();
      if (grupoOutro) grupoOutro.style.display = "none";
    } catch (err) {
      console.error(err);
      alert("Erro de conexão com o servidor.");
    }
  });
})();

// Página Controle: carregar vendas do backend e preencher tabela
(function () {
  const tbody = document.getElementById("tbodyVendas");
  const totalVendasEl = document.getElementById("totalVendas");
  const totalKgEl = document.getElementById("totalKg");
  const totalItensEl = document.getElementById("totalItens");
  const btnLimpar = document.getElementById("btnLimparTabela");

  if (!tbody || !totalVendasEl || !totalKgEl || !totalItensEl) return;

  function formatarData(iso) {
    const partes = String(iso).split("-");
    if (partes.length !== 3) return iso;
    const [ano, mes, dia] = partes;
    return `${dia}/${mes}/${ano}`;
  }

  async function carregar() {
    try {
      const resp = await fetch(`${API_BASE}/listar_vendas.php`);
      const vendas = await resp.json();

      tbody.innerHTML = "";
      let totalVendas = 0;
      let totalKg = 0;

      vendas.forEach((venda) => {
        totalVendas += Number(venda.total_final) || 0;
        totalKg += Number(venda.peso) || 0;

        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td>${formatarData(venda.data_venda)}</td>
          <td>${venda.cliente}${venda.telefone ? "<br><small>" + venda.telefone + "</small>" : ""}</td>
          <td>${venda.especie}</td>
          <td>${Number(venda.peso).toFixed(2).replace(".", ",")}</td>
          <td>${Number(venda.preco_kg).toFixed(2).replace(".", ",")}</td>
          <td>${Number(venda.desconto).toFixed(2).replace(".", ",")}</td>
          <td>${Number(venda.total_final).toFixed(2).replace(".", ",")}</td>
          <td>${venda.pagamento}</td>
          <td>${venda.observacoes || "-"} </td>
        `;
        tbody.appendChild(tr);
      });

      totalVendasEl.textContent = totalVendas.toFixed(2).replace(".", ",");
      totalKgEl.textContent = totalKg.toFixed(2).replace(".", ",");
      totalItensEl.textContent = String(vendas.length);
    } catch (err) {
      console.error(err);
      alert("Erro ao carregar vendas do servidor.");
    }
  }

  carregar();

  if (btnLimpar) {
    btnLimpar.addEventListener("click", async () => {
      if (!confirm("Deseja apagar todas as vendas do banco?")) return;
      try {
        const resp = await fetch(`${API_BASE}/limpar_vendas.php`, { method: "POST" });
        const data = await resp.json();
        if (!resp.ok || !data.ok) {
          console.error(data);
          alert("Erro ao limpar vendas no servidor.");
          return;
        }
        carregar();
      } catch (err) {
        console.error(err);
        alert("Erro de conexão com o servidor.");
      }
    });
  }
})();

// Página Peixes: simulação de carrinho de compras com seis peixes
(function () {
  const botoesAdicionar = document.querySelectorAll("[data-add-produto]");
  const listaPedidoEl = document.getElementById("listaPedido");
  const totalEl = document.getElementById("pedidoTotal");
  const totalKgEl = document.getElementById("pedidoKg");
  const qtdEl = document.getElementById("pedidoQtd");
  const btnFinalizar = document.getElementById("btnFinalizarPedido");

  if (!botoesAdicionar.length || !listaPedidoEl) return;

  let itens = [];

  function atualizarResumo() {
    listaPedidoEl.innerHTML = "";

    let totalValor = 0;
    let totalKg = 0;

    itens.forEach((item, idx) => {
      totalValor += item.subtotal;
      totalKg += item.kg;

      const li = document.createElement("li");
      li.className = "item-pedido";
      li.innerHTML = `
        <div>
          <strong>${item.nome}</strong>
          <span>${item.kg.toFixed(2).replace(".", ",")} kg x R$ ${item.preco.toFixed(2).replace(".", ",")}</span>
        </div>
        <button type="button" class="remover-item" data-remover="${idx}">×</button>
      `;
      listaPedidoEl.appendChild(li);
    });

    totalEl.textContent = "R$ " + totalValor.toFixed(2).replace(".", ",");
    totalKgEl.textContent = totalKg.toFixed(2).replace(".", ",") + " kg";
    qtdEl.textContent = itens.length + (itens.length === 1 ? " item" : " itens");

    listaPedidoEl.querySelectorAll("[data-remover]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const idx = Number(btn.dataset.remover);
        itens.splice(idx, 1);
        atualizarResumo();
      });
    });
  }

  botoesAdicionar.forEach((btn) => {
    btn.addEventListener("click", () => {
      const card = btn.closest("[data-produto]");
      if (!card) return;

      const nome = card.dataset.nome;
      const preco = parseFloat(card.dataset.preco);
      const inputKg = card.querySelector("input[data-kg]");
      const kg = parseFloat((inputKg.value || "").replace(",", "."));

      if (!kg || kg <= 0) {
        alert("Informe o peso em kg antes de adicionar.");
        inputKg.focus();
        return;
      }

      const subtotal = kg * preco;

      itens.push({ nome, kg, preco, subtotal });
      atualizarResumo();
      inputKg.value = "";
    });
  });

  if (btnFinalizar) {
    btnFinalizar.addEventListener("click", () => {
      const nome = document.getElementById("nomeEntrega")?.value.trim();
      const bairro = document.getElementById("bairroEntrega")?.value.trim();

      if (!itens.length) {
        alert("Adicione pelo menos um peixe ao pedido.");
        return;
      }

      if (!nome || !bairro) {
        alert("Preencha os dados de entrega (nome e bairro).");
        return;
      }

      alert(
        "Pedido (simulação) criado com sucesso!\n\n" +
        "Cliente: " + nome + "\n" +
        "Bairro: " + bairro + "\n" +
        "Itens: " + itens.length + "\n" +
        "Total: R$ " + totalEl.textContent.replace("R$ ", "") + "\n\n" +
        "Este fluxo é apenas demonstrativo, sem envio real."
      );
    });
  }
})();

// Função para alternar entre Login e Cadastro
function toggleScreen(tipo) {
    const loginDiv = document.getElementById(`${tipo}-login`);
    const cadastroDiv = document.getElementById(`${tipo}-cadastro`);

    if (loginDiv.classList.contains('hidden')) {
        loginDiv.classList.remove('hidden');
        cadastroDiv.classList.add('hidden');
    } else {
        loginDiv.classList.add('hidden');
        cadastroDiv.classList.remove('hidden');
    }
}

// Função Simulando Cadastro
function realizarCadastro(e, tipo) {
    e.preventDefault();
    // Aqui você conectará com seu Back-end depois
    alert(`Cadastro de ${tipo} realizado! Voltando para o login...`);
    
    toggleScreen(tipo);
}

// Função Simulando Login
function realizarLogin(e, tipo) {
    e.preventDefault();
    // Aqui você conectará com seu Back-end depois
    alert(`Logando como ${tipo}...`);
}

// script.js — lógica da Aba de Controle baseada no Dashboard do projeto React

document.addEventListener('DOMContentLoaded', () => {
  const tbody = document.getElementById('tbodyVendas');
  const totalVendasEl = document.getElementById('totalVendas');
  const totalKgEl = document.getElementById('totalKg');
  const totalItensEl = document.getElementById('totalItens');
  const btnLimpar = document.getElementById('btnLimparTabela');

  // Carrega as vendas assim que a página abre
  carregarVendas();

  // Botão de limpar histórico
  if (btnLimpar) {
    btnLimpar.addEventListener('click', () => {
      if (confirm('Tem certeza que deseja limpar todo o histórico de vendas?')) {
        limparHistorico();
      }
    });
  }

  // ----------------- FUNÇÕES -----------------

  async function carregarVendas() {
    try {
      // Aqui é onde adaptamos a "aba de controle" do projeto React:
      // Em vez de MOCK_SALES_DATA, buscamos do backend PHP
      const response = await fetch('listar_vendas.php');
      if (!response.ok) {
        throw new Error('Erro ao carregar vendas');
      }

      const vendas = await response.json();
      preencherTabela(vendas);
      atualizarResumo(vendas);

    } catch (erro) {
      console.error('Erro ao buscar vendas:', erro);
      // Se quiser, mostra uma mensagem na tela em vez de só no console
      if (tbody) {
        tbody.innerHTML = `
          <tr>
            <td colspan="9" style="color:#ff7777; text-align:center;">
              Não foi possível carregar as vendas. Verifique o listar_vendas.php.
            </td>
          </tr>
        `;
      }
      atualizarResumo([]); // zera os totais
    }
  }

  function preencherTabela(vendas) {
    if (!tbody) return;
    tbody.innerHTML = '';

    if (!vendas || vendas.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="9" style="text-align:center; color:#aaa;">
            Nenhuma venda encontrada.
          </td>
        </tr>
      `;
      return;
    }

    vendas.forEach(venda => {
      // ⚠️ ADAPTE esses nomes aos campos que o seu listar_vendas.php retorna
      const data = formatarData(venda.data_venda || venda.data || '');
      const cliente = venda.nome_cliente || venda.cliente || '-';
      const peixe = venda.tipo_peixe || venda.peixe || '-';
      const kg = Number(venda.peso_kg ?? venda.kg ?? 0);
      const precoKg = Number(venda.preco_kg ?? venda.precoKg ?? 0);
      const desconto = Number(venda.desconto ?? 0);
      const total = Number(venda.total ?? 0);
      const pagamento = venda.forma_pagamento || venda.pagamento || '-';
      const obs = venda.observacoes || venda.obs || '';

      const tr = document.createElement('tr');

      tr.innerHTML = `
        <td>${data}</td>
        <td><strong>${escapeHtml(cliente)}</strong></td>
        <td>${escapeHtml(peixe)}</td>
        <td class="col-kg">${formatarKg(kg)}</td>
        <td>${formatarMoeda(precoKg)}</td>
        <td>${desconto ? formatarMoeda(desconto) : '-'}</td>
        <td class="col-price">${formatarMoeda(total)}</td>
        <td>${escapeHtml(pagamento)}</td>
        <td style="color:#aaa; font-size:12px;">${escapeHtml(obs)}</td>
      `;

      tbody.appendChild(tr);
    });
  }

  function atualizarResumo(vendas) {
    vendas = vendas || [];

    const totalFaturamento = vendas.reduce((acc, venda) => {
      const total = Number(venda.total ?? 0);
      return acc + (isNaN(total) ? 0 : total);
    }, 0);

    const totalPeso = vendas.reduce((acc, venda) => {
      const kg = Number(venda.peso_kg ?? venda.kg ?? 0);
      return acc + (isNaN(kg) ? 0 : kg);
    }, 0);

    const totalItens = vendas.length;

    if (totalVendasEl) totalVendasEl.textContent = formatarMoeda(totalFaturamento);
    if (totalKgEl) totalKgEl.textContent = formatarKg(totalPeso);
    if (totalItensEl) totalItensEl.textContent = String(totalItens);
  }

  async function limparHistorico() {
    try {
      // Aqui você pode decidir:
      // 1) Só limpar visualmente (não mexe no banco)
      // 2) Chamar um PHP (ex: limpar_vendas.php) para apagar do banco

      // Exemplo chamando um endpoint para limpar no banco:
      const resp = await fetch('limpar_vendas.php', { method: 'POST' });
      if (!resp.ok) {
        throw new Error('Erro ao limpar vendas');
      }

      // Depois de limpar no backend, zera na tela
      preencherTabela([]);
      atualizarResumo([]);

    } catch (erro) {
      console.error('Erro ao limpar histórico:', erro);
      alert('Não foi possível limpar o histórico. Confira o limpar_vendas.php.');
    }
  }

  // --------- Utils de formatação (tipo o que o React fazia com os dados) ---------

  function formatarMoeda(valor) {
    if (isNaN(valor)) valor = 0;
    return valor.toLocaleString('pt-BR', {
      style: 'currency',
      currency: 'BRL'
    });
  }

  function formatarKg(kg) {
    if (isNaN(kg)) kg = 0;
    return `${kg.toLocaleString('pt-BR', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    })} kg`;
  }

  function formatarData(dataStr) {
    if (!dataStr) return '-';
    // tenta converter 'YYYY-MM-DD' -> 'DD/MM/YYYY'
    const partes = dataStr.split('-');
    if (partes.length === 3) {
      return `${partes[2]}/${partes[1]}/${partes[0]}`;
    }
    return dataStr;
  }

  function escapeHtml(str) {
    if (!str) return '';
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }
});
