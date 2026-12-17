// A minha mala: marcar itens, barra de progresso e itens próprios, tudo guardado no localStorage
//
// Cada tipo de viagem tem a sua lista. O que fica guardado, com a chave "mala", é um objeto assim:
//   {
//     "praia":    { "marcados": ["Fato de banho", "Meias"], "extra": ["Livro para o avião"] },
//     "aventura": { "marcados": [], "extra": [] }
//   }
// marcados = os itens já na mala · extra = os itens acrescentados pela pessoa

const seletorTipo = document.querySelector("#tipo-mala");
const grupos = document.querySelector("#grupos-mala");
const listaExtra = document.querySelector("#itens-extra");
const semItens = document.querySelector("#sem-itens");
const formAcrescentar = document.querySelector("#form-acrescentar");
const campoNovoItem = document.querySelector("#novo-item");
const barra = document.querySelector("#barra-progresso");
const textoProgresso = document.querySelector("#texto-progresso");
const percentagem = document.querySelector("#percentagem");
const botaoLimpar = document.querySelector("#limpar-mala");

// ---------- Guardar e ler ----------

function lerEstado() {
  try {
    return JSON.parse(localStorage.getItem("mala")) || {};
  } catch (erro) {
    return {};
  }
}

function guardarEstado() {
  try {
    localStorage.setItem("mala", JSON.stringify(estado));
  } catch (erro) {
    // sem localStorage, a lista funciona mas não fica guardada
  }
}

let estado = lerEstado();

// O tipo escolhido nos botões de rádio ("praia", "cidade", …)
function tipoAtual() {
  return seletorTipo.querySelector("input:checked").value;
}

// Os dados do tipo atual (cria-os vazios na primeira vez)
function dadosDoTipo() {
  const tipo = tipoAtual();
  if (!estado[tipo]) {
    estado[tipo] = { marcados: [], extra: [] };
  }
  return estado[tipo];
}

// ---------- Mostrar ----------

// Escreve a lista dos itens próprios. Usa createElement e textContent (e não innerHTML)
// porque o texto foi escrito pela pessoa: assim um "<" é sempre só texto, nunca HTML.
function mostrarExtras() {
  const dados = dadosDoTipo();
  listaExtra.innerHTML = ""; // esvaziar antes de voltar a escrever

  dados.extra.forEach((item) => {
    const li = document.createElement("li");

    const label = document.createElement("label");
    const caixa = document.createElement("input");
    caixa.type = "checkbox";
    caixa.value = item;
    const texto = document.createElement("span");
    texto.textContent = item;
    label.append(caixa, " ", texto);

    const retirar = document.createElement("button");
    retirar.type = "button";
    retirar.className = "retirar";
    retirar.dataset.retirar = item;
    retirar.textContent = "✕";
    retirar.setAttribute("aria-label", "Retirar " + item);

    li.append(label, retirar);
    listaExtra.append(li);
  });

  semItens.hidden = dados.extra.length > 0;
}

// As caixas que contam para o progresso: só as dos grupos visíveis
function caixasVisiveis() {
  return [...grupos.querySelectorAll('section:not([hidden]) input[type="checkbox"]')];
}

function atualizarProgresso() {
  const caixas = caixasVisiveis();
  const total = caixas.length;
  const feitos = caixas.filter((caixa) => caixa.checked).length;
  const pct = total > 0 ? Math.round((feitos / total) * 100) : 0;

  barra.value = pct;
  percentagem.textContent = pct + "%";
  textoProgresso.textContent = pct === 100 ? "Mala pronta! Boa viagem." : feitos + " de " + total + " itens na mala";
}

// Mostra a lista do tipo escolhido: o grupo certo, os itens próprios e as caixas marcadas
function mostrarLista() {
  const tipo = tipoAtual();

  document.querySelectorAll(".grupo-tipo").forEach((grupo) => {
    grupo.hidden = grupo.dataset.tipo !== tipo;
  });

  mostrarExtras();

  const marcados = dadosDoTipo().marcados;
  caixasVisiveis().forEach((caixa) => {
    caixa.checked = marcados.includes(caixa.value);
  });

  atualizarProgresso();
}

// ---------- Eventos ----------

// Marcar ou desmarcar um item. Um só "ouvinte" no contentor apanha as caixas todas,
// incluindo as dos itens próprios, que são criadas mais tarde.
grupos.addEventListener("change", (evento) => {
  if (evento.target.type !== "checkbox") {
    return;
  }
  const dados = dadosDoTipo();
  const item = evento.target.value;
  if (evento.target.checked) {
    dados.marcados.push(item);
  } else {
    dados.marcados = dados.marcados.filter((m) => m !== item);
  }
  guardarEstado();
  atualizarProgresso();
});

// Retirar um item próprio (botão ✕)
listaExtra.addEventListener("click", (evento) => {
  const botao = evento.target.closest("[data-retirar]");
  if (!botao) {
    return;
  }
  const dados = dadosDoTipo();
  const item = botao.dataset.retirar;
  dados.extra = dados.extra.filter((e) => e !== item);
  dados.marcados = dados.marcados.filter((m) => m !== item);
  guardarEstado();
  mostrarLista();
});

// Acrescentar um item próprio
formAcrescentar.addEventListener("submit", (evento) => {
  evento.preventDefault(); // não enviar o formulário: tudo se passa nesta página
  const item = campoNovoItem.value.trim();
  if (item === "") {
    return;
  }
  const dados = dadosDoTipo();
  if (!dados.extra.includes(item)) {
    dados.extra.push(item);
  }
  guardarEstado();
  campoNovoItem.value = "";
  mostrarLista();
  campoNovoItem.focus(); // pronto para escrever o próximo
});

// Mudar o tipo de viagem
seletorTipo.addEventListener("change", mostrarLista);

// Recomeçar: apaga os marcados e os itens próprios deste tipo
botaoLimpar.addEventListener("click", () => {
  if (!confirm("Queres mesmo recomeçar a lista? Os itens marcados e os teus itens deste tipo de viagem são apagados.")) {
    return;
  }
  estado[tipoAtual()] = { marcados: [], extra: [] };
  guardarEstado();
  mostrarLista();
});

mostrarLista();
