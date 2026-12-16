// O tempo agora no destino (página de um pack)
// Pergunta a temperatura à Open-Meteo, uma API pública que não precisa de chave.
//
// As coordenadas vêm da base de dados: o PHP escreve-as no HTML, em data-latitude e data-longitude.
// A resposta é um objeto JSON; só interessa esta parte:
//   { "current": { "temperature_2m": 18.4, "weather_code": 2 } }

const blocoTempo = document.querySelector("#tempo");

// O weather_code é um número: este objeto diz o que significa cada um
const DESCRICOES = {
  0: "Céu limpo",
  1: "Pouco nublado",
  2: "Parcialmente nublado",
  3: "Nublado",
  45: "Nevoeiro",
  48: "Nevoeiro com geada",
  51: "Chuvisco fraco",
  53: "Chuvisco",
  55: "Chuvisco forte",
  56: "Chuvisco gelado",
  57: "Chuvisco gelado",
  61: "Chuva fraca",
  63: "Chuva",
  65: "Chuva forte",
  66: "Chuva gelada",
  67: "Chuva gelada",
  71: "Neve fraca",
  73: "Neve",
  75: "Neve forte",
  77: "Grãos de neve",
  80: "Aguaceiros fracos",
  81: "Aguaceiros",
  82: "Aguaceiros fortes",
  85: "Aguaceiros de neve",
  86: "Aguaceiros de neve",
  95: "Trovoada",
  96: "Trovoada com granizo",
  99: "Trovoada com granizo",
};

async function carregarTempo() {
  const temperatura = document.querySelector("#tempo-temperatura");
  const estadoTempo = document.querySelector("#tempo-estado");

  const url =
    "https://api.open-meteo.com/v1/forecast" +
    "?latitude=" + blocoTempo.dataset.latitude +
    "&longitude=" + blocoTempo.dataset.longitude +
    "&current=temperature_2m,weather_code&timezone=auto";

  try {
    const resposta = await fetch(url);
    if (!resposta.ok) {
      throw new Error("A Open-Meteo respondeu com o código " + resposta.status);
    }
    const dados = await resposta.json();
    const atual = dados.current;

    temperatura.textContent = Math.round(atual.temperature_2m) + " °C";
    temperatura.hidden = false;
    // Um código que não esteja no objeto dá undefined: nesse caso fica só a temperatura
    estadoTempo.textContent = DESCRICOES[atual.weather_code] || "";
  } catch (erro) {
    // Sem internet, ou com a API em baixo: o resto da página continua a funcionar
    console.error(erro);
    estadoTempo.textContent = "Não conseguimos ver o tempo agora. Espreita outra vez daqui a pouco!";
  }
}

// Na página "Pack não encontrado" este bloco não existe
if (blocoTempo) {
  carregarTempo();
}
