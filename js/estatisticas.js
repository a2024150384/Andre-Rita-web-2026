// Estatísticas: vai buscar os dados em JSON a api/estatisticas.php e desenha a página
//   1. cartões com os totais   2. conclusões (frases)   3. barras   4. packs sem pedidos
//
// Do objeto que chega da API, esta página usa:
//   {
//     "totais": { "pedidos": 15, "pessoas": 37, … },
//     "valor_estimado": { "total": 20100, … },
//     "top_packs": [ { "pack": "Escapadinha em Roma", "pedidos": 4, "pessoas": 8, "valor_estimado": 4160 }, … ],
//     "procura_por_tipo": [ { "tipo": "cultura", "packs": 4, "pedidos": 6 }, … ],
//     "pedidos_por_mes_viagem": [ { "mes": "2027-04", "total": 3 }, … ],
//     "grupo": { "media_pessoas": 2.5, "distribuicao": [ { "pessoas": 2, "total": 8 }, … ] },
//     "packs_sem_pedidos": [ "Praga", … ]
//   }

const estado = document.querySelector("#estado");
const conteudo = document.querySelector("#conteudo");

const MESES = ["janeiro", "fevereiro", "março", "abril", "maio", "junho",
               "julho", "agosto", "setembro", "outubro", "novembro", "dezembro"];

// ---------- Textos ----------

// "2026-10" → "outubro de 2026"
function nomeDoMes(mes) {
  const [ano, numero] = mes.split("-");
  return MESES[Number(numero) - 1] + " de " + ano;
}

// "cidade" → "Cidade"
function comMaiuscula(texto) {
  return texto[0].toUpperCase() + texto.slice(1);
}

// 1 → "1 pedido" · 3 → "3 pedidos"
function contar(numero, singular, plural) {
  return numero + " " + (numero === 1 ? singular : plural);
}

// 20100 → "20 100 €" (à maneira portuguesa)
function emEuros(valor) {
  return valor.toLocaleString("pt-PT") + " €";
}

// ["abril", "maio", "junho"] → "abril, maio e junho"
function juntarNomes(nomes) {
  if (nomes.length === 1) {
    return nomes[0];
  }
  return nomes.slice(0, -1).join(", ") + " e " + nomes[nomes.length - 1];
}

// ---------- Desenhar ----------

// Cria um elemento já com texto. Usa textContent (e não innerHTML): o texto nunca é lido como HTML.
function criarElemento(etiqueta, texto) {
  const elemento = document.createElement(etiqueta);
  elemento.textContent = texto;
  return elemento;
}

// Um cartão: o número em grande e a explicação por baixo
function desenharTotal(valor, explicacao) {
  const li = document.createElement("li");
  li.append(criarElemento("strong", valor), criarElemento("span", explicacao));
  document.querySelector("#totais").append(li);
}

// Escreve uma lista de textos, um <li> para cada (conclusões e packs sem pedidos)
function desenharLista(idLista, textos) {
  const lista = document.querySelector(idLista);
  textos.forEach((texto) => lista.append(criarElemento("li", texto)));
}

// Desenha um gráfico de barras. Cada linha é { nome, barras }, e cada barra é { valor, texto, classe }.
// Quase todos os gráficos têm uma barra por linha; o dos tipos tem duas (pedidos e packs).
// O valor MÁXIMO do gráfico ocupa 100% da largura; os outros são proporcionais a esse.
function desenharBarras(idLista, linhas) {
  const lista = document.querySelector(idLista);
  const valores = linhas.flatMap((linha) => linha.barras.map((barra) => barra.valor)); // todos, numa só lista
  const maximo = Math.max(...valores, 1); // o 1 evita dividir por 0

  linhas.forEach((linha) => {
    const li = document.createElement("li");
    li.append(criarElemento("span", linha.nome));

    linha.barras.forEach((dados) => {
      const texto = criarElemento("span", dados.texto);
      texto.className = "valor";

      const fundo = document.createElement("div");
      fundo.className = "barra-fundo";
      const barra = document.createElement("div");
      barra.className = "barra " + (dados.classe || "");
      barra.style.width = (dados.valor / maximo) * 100 + "%";
      fundo.append(barra);

      li.append(texto, fundo);
    });

    lista.append(li);
  });
}

// ---------- Conclusões ----------

// Os elementos com o valor mais alto no campo indicado: um só, ou vários se houver empate
function comMaisPedidos(linhas, campo) {
  const maximo = Math.max(...linhas.map((linha) => linha[campo]));
  return linhas.filter((linha) => linha[campo] === maximo);
}

// "O mês … é abril" ou, com empate, "Os meses … são abril e maio"
function fraseMaximo(singular, plural, nomes) {
  return nomes.length === 1 ? singular + " é " + nomes[0] : plural + " são " + juntarNomes(nomes);
}

// Devolve a lista de frases, escritas a partir dos dados (mudam sozinhas quando há pedidos novos)
function escreverConclusoes(dados) {
  const total = dados.totais.pedidos;
  if (total === 0) {
    return ["Ainda não há pedidos para tirar conclusões."];
  }
  const frases = [];

  const packs = comMaisPedidos(dados.top_packs, "pedidos");
  const percentagem = Math.round((packs[0].pedidos / total) * 100);
  frases.push(
    fraseMaximo("O pack mais pedido", "Os packs mais pedidos", packs.map((linha) => linha.pack)) +
    ", com " + contar(packs[0].pedidos, "pedido", "pedidos") + (packs.length > 1 ? " cada" : "") +
    " (" + percentagem + "% do total)."
  );

  const tipos = comMaisPedidos(dados.procura_por_tipo, "pedidos");
  frases.push(
    fraseMaximo("O tipo de viagem mais procurado", "Os tipos de viagem mais procurados", tipos.map((linha) => linha.tipo)) +
    ", com " + contar(tipos[0].pedidos, "pedido", "pedidos") + (tipos.length > 1 ? " cada." : ".")
  );

  // O mês é opcional: pode haver pedidos e nenhum ter mês
  if (dados.pedidos_por_mes_viagem.length > 0) {
    const meses = comMaisPedidos(dados.pedidos_por_mes_viagem, "total");
    frases.push(
      fraseMaximo("O mês de viagem mais pedido", "Os meses de viagem mais pedidos", meses.map((linha) => nomeDoMes(linha.mes))) +
      ", com " + contar(meses[0].total, "pedido", "pedidos") + (meses.length > 1 ? " cada." : ".")
    );
  }

  const semPedidos = dados.packs_sem_pedidos.length;
  if (semPedidos > 0) {
    frases.push(contar(semPedidos, "pack ainda não tem", "packs ainda não têm") + " pedidos.");
  }
  return frases;
}

// ---------- Juntar tudo ----------

function mostrarEstatisticas(dados) {
  desenharTotal(dados.totais.pedidos, "pedidos recebidos");
  desenharTotal(dados.totais.pessoas, "pessoas nesses pedidos");
  desenharTotal(emEuros(dados.valor_estimado.total), "valor estimado dos pedidos");
  desenharTotal(dados.grupo.media_pessoas.toLocaleString("pt-PT"), "pessoas por pedido, em média");

  desenharLista("#lista-conclusoes", escreverConclusoes(dados));

  // map() transforma cada linha do JSON no formato { nome, barras } do desenharBarras()
  desenharBarras("#barras-top", dados.top_packs.map((linha) => ({
    nome: linha.pack,
    barras: [{
      valor: linha.pedidos,
      texto: contar(linha.pedidos, "pedido", "pedidos") + " · " + emEuros(linha.valor_estimado),
    }],
  })));

  desenharBarras("#barras-tipo", dados.procura_por_tipo.map((linha) => ({
    nome: comMaiuscula(linha.tipo),
    barras: [
      { valor: linha.pedidos, texto: contar(linha.pedidos, "pedido", "pedidos") },
      { valor: linha.packs, texto: contar(linha.packs, "pack", "packs"), classe: "barra-packs" },
    ],
  })));

  desenharBarras("#barras-mes", dados.pedidos_por_mes_viagem.map((linha) => ({
    nome: nomeDoMes(linha.mes),
    barras: [{ valor: linha.total, texto: contar(linha.total, "pedido", "pedidos") }],
  })));

  desenharBarras("#barras-grupo", dados.grupo.distribuicao.map((linha) => ({
    nome: contar(linha.pessoas, "pessoa", "pessoas"),
    barras: [{ valor: linha.total, texto: contar(linha.total, "pedido", "pedidos") }],
  })));

  const semPedidos = dados.packs_sem_pedidos;
  desenharLista("#sem-pedidos", semPedidos.length > 0 ? semPedidos : ["Todos os packs já têm pedidos."]);
}

async function carregarEstatisticas() {
  try {
    const resposta = await fetch("api/estatisticas.php");
    // O fetch só falha sozinho se não houver ligação; um erro 500 tem de ser verificado aqui
    if (!resposta.ok) {
      throw new Error("A API respondeu com o código " + resposta.status);
    }
    const dados = await resposta.json(); // de texto JSON para objeto JavaScript

    mostrarEstatisticas(dados);
    estado.hidden = true;
    conteudo.hidden = false;
  } catch (erro) {
    console.error(erro); // o pormenor fica na consola, para quem programa
    estado.textContent = "Não foi possível carregar as estatísticas. Tenta outra vez daqui a pouco.";
  }
}

carregarEstatisticas();
