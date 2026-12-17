// Favoritos: o coração de cada pack, o número no menu e a lista "Os meus favoritos"
// Os códigos dos packs marcados ficam no localStorage, com a chave "favoritos",
// numa lista guardada como texto JSON: ["roma","praga"].
//
// Este ficheiro está ligado em TODAS as páginas, por causa do número ao lado de "Favoritos" no menu.
// O resto só acontece nas páginas que têm os elementos respetivos:
//   - botões com data-favorito="codigo" (o coração, escrito pela função botaoFavorito() do inc/funcoes.php)
//     → index.php, packs.php, pack.php e favoritos.php
//   - o botão "Ver só os favoritos" (#so-favoritos) → packs.php
//   - a lista com o atributo data-so-favoritos → favoritos.php: aí o filtro está SEMPRE ligado,
//     por isso tirar o coração a um pack faz o cartão desaparecer logo.

// Lê a lista guardada (ou uma lista vazia, na primeira visita)
function lerFavoritos() {
  try {
    return JSON.parse(localStorage.getItem("favoritos")) || [];
  } catch (erro) {
    return [];
  }
}

function guardarFavoritos(lista) {
  try {
    localStorage.setItem("favoritos", JSON.stringify(lista));
  } catch (erro) {
    // sem localStorage, os favoritos não ficam guardados
  }
}

let favoritos = lerFavoritos();
const coracoes = document.querySelectorAll("[data-favorito]");
const contador = document.querySelector("#contador-favoritos");
const botaoSoFavoritos = document.querySelector("#so-favoritos");
const listaSoFavoritos = document.querySelector("[data-so-favoritos]");
const avisoSemFavoritos = document.querySelector("#sem-favoritos");

// O número ao lado de "Favoritos" no menu
function mostrarContador() {
  if (contador) {
    contador.textContent = favoritos.length;
  }
}

// Liga ou desliga cada coração conforme a lista
function mostrarCoracoes() {
  coracoes.forEach((coracao) => {
    const marcado = favoritos.includes(coracao.dataset.favorito);
    coracao.setAttribute("aria-pressed", marcado ? "true" : "false");
  });
}

// Esconde os cartões que não são favoritos, quando o filtro está ligado:
//   na página dos favoritos está sempre ligado; na dos packs, só se o botão estiver carregado.
function filtrarFavoritos() {
  if (!botaoSoFavoritos && !listaSoFavoritos) {
    return; // esta página não tem filtro
  }
  const ligado = listaSoFavoritos !== null || botaoSoFavoritos.getAttribute("aria-pressed") === "true";
  let visiveis = 0;

  coracoes.forEach((coracao) => {
    const cartao = coracao.closest("li");
    const mostrar = !ligado || favoritos.includes(coracao.dataset.favorito);
    cartao.hidden = !mostrar;
    if (mostrar) {
      visiveis++;
    }
  });

  // Aviso quando o filtro está ligado e não sobra nenhum cartão
  avisoSemFavoritos.hidden = !(ligado && visiveis === 0);

  // Na página dos favoritos, a lista começa escondida (para não se verem todos os packs
  // durante um instante); depois de filtrada, já se pode mostrar
  if (listaSoFavoritos) {
    listaSoFavoritos.hidden = visiveis === 0;
  }
}

// Clicar num coração: acrescenta ou tira o pack da lista
coracoes.forEach((coracao) => {
  coracao.addEventListener("click", () => {
    const codigo = coracao.dataset.favorito;
    if (favoritos.includes(codigo)) {
      favoritos = favoritos.filter((f) => f !== codigo);
    } else {
      favoritos.push(codigo);
    }
    guardarFavoritos(favoritos);
    mostrarCoracoes();
    mostrarContador();
    filtrarFavoritos();
  });
});

// Ligar e desligar o filtro "Ver só os favoritos" (página dos packs)
if (botaoSoFavoritos) {
  botaoSoFavoritos.addEventListener("click", () => {
    const ligado = botaoSoFavoritos.getAttribute("aria-pressed") === "true";
    botaoSoFavoritos.setAttribute("aria-pressed", ligado ? "false" : "true");
    filtrarFavoritos();
  });
}

mostrarCoracoes();
mostrarContador();
filtrarFavoritos();
