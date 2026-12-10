// Confirmação antes de enviar formulários sensíveis
document.querySelectorAll("form[data-confirm]").forEach((form) => {
  form.addEventListener("submit", (e) => {
    if (!confirm(form.dataset.confirm)) e.preventDefault();
  });
});

// Máscara de telefone
document.querySelectorAll("[data-mask=tel]").forEach((campo) => {
  campo.addEventListener("input", () => {
    const v = campo.value.replace(/\D/g, "").slice(0, 11);
    campo.value = v
      .replace(/^(\d{2})(\d)/, "($1) $2")
      .replace(/(\d{5})(\d{1,4})$/, "$1-$2");
  });
});

// Mostrar/ocultar senha no login
document.querySelectorAll("[data-toggle-senha]").forEach((botao) => {
  botao.addEventListener("click", () => {
    const campo = botao.parentElement.querySelector("input");
    const mostrar = campo.type === "password";
    campo.type = mostrar ? "text" : "password";
    botao.querySelector("i").className = mostrar ? "bi bi-eye-slash" : "bi bi-eye";
  });
});

// Formulário do estudante em etapas
const wizard = document.querySelector("[data-wizard]");
if (wizard) {
  const passos = [...wizard.querySelectorAll(".passo")];
  const pills = [...wizard.querySelectorAll(".pill")];
  const btnVoltar = wizard.querySelector(".btn-voltar");
  const btnProximo = wizard.querySelector(".btn-proximo");
  const btnSalvar = wizard.querySelector(".btn-salvar");
  let atual = 0;

  const mostrar = () => {
    passos.forEach((p, i) => p.classList.toggle("d-none", i !== atual));
    pills.forEach((p, i) => p.classList.toggle("active", i === atual));
    btnVoltar.classList.toggle("invisible", atual === 0);
    btnProximo.classList.toggle("d-none", atual === passos.length - 1);
    btnSalvar.classList.toggle("d-none", atual !== passos.length - 1);
  };

  const avancar = () => {
    const campos = [...passos[atual].querySelectorAll("input, select, textarea")];
    if (campos.every((c) => c.reportValidity())) {
      atual++;
      mostrar();
    }
  };

  btnProximo.addEventListener("click", avancar);
  btnVoltar.addEventListener("click", () => {
    atual--;
    mostrar();
  });

  // Enter avança de etapa em vez de enviar o formulário incompleto
  wizard.addEventListener("keydown", (e) => {
    if (e.key === "Enter" && e.target.tagName !== "TEXTAREA" && atual < passos.length - 1) {
      e.preventDefault();
      avancar();
    }
  });

  // Campo condicional: acessibilidade
  const apoio = document.getElementById("apoio");
  const caixa = document.getElementById("boxAcessibilidade");
  apoio.addEventListener("change", () => caixa.classList.toggle("d-none", !apoio.checked));

  mostrar();
}

// Validação do retorno no registro de atendimento
const formAtendimento = document.querySelector('form[action*="atendimento/salvar"]');
if (formAtendimento) {
  formAtendimento.addEventListener("submit", (e) => {
    const { data, retorno } = formAtendimento;
    if (retorno.value && retorno.value < data.value) {
      e.preventDefault();
      alert("O retorno não pode ser anterior à data do atendimento.");
    } else if (!formAtendimento.querySelector('[name="categorias[]"]:checked')) {
      e.preventDefault();
      alert("Marque ao menos uma categoria da demanda.");
    }
  });
}

// Gráficos do painel
const lerDados = (canvas) => ({
  rotulos: JSON.parse(canvas.dataset.labels),
  valores: JSON.parse(canvas.dataset.values),
});

const grafico = document.getElementById("grafico");
if (grafico && window.Chart) {
  const { rotulos, valores } = lerDados(grafico);

  // Escreve o valor no fim de cada barra
  const rotuloNaBarra = {
    id: "rotuloNaBarra",
    afterDatasetsDraw(chart) {
      const { ctx } = chart;
      ctx.save();
      ctx.font = "bold 13px system-ui, sans-serif";
      ctx.fillStyle = "#0B2A6B";
      ctx.textBaseline = "middle";
      chart.getDatasetMeta(0).data.forEach((barra, i) => ctx.fillText(valores[i], barra.x + 8, barra.y));
      ctx.restore();
    },
  };

  new Chart(grafico, {
    type: "bar",
    data: {
      labels: rotulos,
      datasets: [{ data: valores, backgroundColor: "#1E7FD8", hoverBackgroundColor: "#0B2A6B", borderRadius: 6, maxBarThickness: 28 }],
    },
    plugins: [rotuloNaBarra],
    options: {
      indexAxis: "y",
      maintainAspectRatio: false,
      layout: { padding: { right: 24 } },
      plugins: { legend: { display: false } },
      scales: {
        x: { beginAtZero: true, suggestedMax: Math.max(...valores) + 1, ticks: { precision: 0 }, grid: { color: "#eef2f7" } },
        y: { grid: { display: false } },
      },
    },
  });
}

const graficoMes = document.getElementById("graficoMes");
if (graficoMes && window.Chart) {
  const { rotulos, valores } = lerDados(graficoMes);
  new Chart(graficoMes, {
    type: "bar",
    data: { labels: rotulos, datasets: [{ data: valores, backgroundColor: "#1E7FD8", borderRadius: 6, maxBarThickness: 40 }] },
    options: {
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: "#eef2f7" } }, x: { grid: { display: false } } },
    },
  });
}

// Campos condicionais do registro de atendimento
if (formAtendimento) {
  const tipoAcao = formAtendimento.tipo_acao;
  const caixaRede = document.getElementById("boxRede");
  const aviso = document.getElementById("avisoViolencia");
  const urgente = document.getElementById("urgente");

  // Destino na rede de proteção só aparece para "Articulação com a rede de proteção"
  const atualizarRede = () => {
    const ativo = tipoAcao.selectedOptions[0].dataset.gatilho === "rede";
    caixaRede.classList.toggle("d-none", !ativo);
    caixaRede.querySelector("select").required = ativo;
  };
  tipoAcao.addEventListener("change", atualizarRede);
  atualizarRede();

  // Suspeita de violação de direitos: alerta e marca como urgente
  formAtendimento.querySelectorAll('[name="categorias[]"]').forEach((caixa) => {
    caixa.addEventListener("change", () => {
      if (caixa.dataset.gatilho === "urgencia" && caixa.checked) {
        aviso.classList.remove("d-none");
        urgente.checked = true;
      } else if (caixa.dataset.gatilho === "urgencia" && !caixa.checked) {
        aviso.classList.add("d-none");
      }
    });
  });
}
