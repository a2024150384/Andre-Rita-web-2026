// Página de contactos: duas coisas
//   1. Resumo do pedido: preço total estimado = preço por pessoa × número de pessoas
//   2. Validação do formulário: um erro por baixo de cada campo, antes de enviar
//
// ---------- 1. Resumo do pedido ----------
// Sempre que se escolhe outro pack ou se muda o número de pessoas, recalcula o total.
//
// Os preços vêm da base de dados: o PHP escreve-os em cada <option> do <select>,
// no atributo data-preco (ex.: <option value="roma" data-preco="520">).
// Em JavaScript, esse atributo lê-se com opcao.dataset.preco.

const campoPack = document.querySelector("#pack");
const campoPessoas = document.querySelector("#pessoas");

const resumoVazio = document.querySelector("#resumo-vazio");
const resumoPack = document.querySelector("#resumo-pack");
const resumoNome = document.querySelector("#resumo-nome");
const resumoDetalhes = document.querySelector("#resumo-detalhes");
const resumoPreco = document.querySelector("#resumo-preco");
const resumoPessoas = document.querySelector("#resumo-pessoas");
const resumoTotal = document.querySelector("#resumo-total");

function atualizarResumo() {
  const opcao = campoPack.options[campoPack.selectedIndex];

  // Ainda nenhum pack escolhido: mostra só a frase "Escolhe um pack…"
  if (opcao.value === "") {
    resumoVazio.hidden = false;
    resumoPack.hidden = true;
    return;
  }

  const preco = Number(opcao.dataset.preco);
  const pessoas = Number(campoPessoas.value); // campo vazio dá 0
  // As mesmas regras do min="1" max="10" do campo
  const pessoasValidas = Number.isInteger(pessoas) && pessoas >= 1 && pessoas <= 10;

  resumoNome.textContent = opcao.textContent;
  resumoDetalhes.textContent = opcao.dataset.detalhes;
  resumoPreco.textContent = preco + " €";
  resumoPessoas.textContent = pessoasValidas ? pessoas : "—";
  resumoTotal.textContent = pessoasValidas ? preco * pessoas + " €" : "—";

  resumoVazio.hidden = true;
  resumoPack.hidden = false;
}

// "change" no <select>: quando se escolhe outro pack
// "input" no número: a cada tecla ou clique nas setas, sem esperar que se saia do campo
campoPack.addEventListener("change", atualizarResumo);
campoPessoas.addEventListener("input", atualizarResumo);

// Também ao abrir a página: o browser pode ter guardado os valores (ex.: ao voltar atrás)
atualizarResumo();

// ---------- 2. Validação do formulário ----------
// Isto só ajuda quem preenche: quem decide é o PHP (contactos.php), que valida tudo outra vez.
//
// Uma regra por campo: o id, a mensagem de erro e uma função que devolve true se o campo está certo.
// checkValidity() verifica os atributos do HTML (required, pattern, min, max, type="email"…).
const regras = [
  {
    id: "nome",
    mensagem: "O nome tem de ter pelo menos 3 caracteres.",
    // trim(): só espaços não contam como nome
    valido: (campo) => campo.value.trim().length >= 3,
  },
  {
    id: "email",
    mensagem: "Indica um email válido (ex.: nome@exemplo.pt).",
    // O browser aceita "ana@gmail"; a segunda condição obriga a acabar em .pt, .com…
    valido: (campo) => campo.checkValidity() && /\.[a-z]{2,}$/i.test(campo.value),
  },
  {
    id: "telemovel",
    mensagem: "O telemóvel tem de ter 9 algarismos e começar por 9 (ex.: 912345678).",
    valido: (campo) => campo.checkValidity(), // vazio também é válido: é opcional
  },
  {
    id: "pack",
    mensagem: "Escolhe um pack da lista.",
    valido: (campo) => campo.checkValidity(),
  },
  {
    id: "pessoas",
    mensagem: "O número de pessoas tem de ser entre 1 e 10.",
    valido: (campo) => campo.checkValidity(),
  },
  {
    id: "mes",
    mensagem: "Indica um mês válido, que ainda não tenha passado.",
    // Há browsers que não verificam o min num campo de mês: compara-se também o texto ("2026-11" < "2026-12")
    valido: (campo) => campo.checkValidity() && (campo.value === "" || campo.value >= campo.min),
  },
];

// Verifica um campo, mostra ou esconde a mensagem, e devolve true se está certo
function validarCampo(regra) {
  const campo = document.querySelector("#" + regra.id);
  const textoErro = document.querySelector("#erro-" + regra.id);
  const certo = regra.valido(campo);

  campo.setAttribute("aria-invalid", certo ? "false" : "true"); // a borda vermelha está no CSS
  textoErro.textContent = certo ? "" : regra.mensagem;
  textoErro.hidden = certo;
  return certo;
}

regras.forEach((regra) => {
  const campo = document.querySelector("#" + regra.id);

  // "blur": ao sair do campo
  campo.addEventListener("blur", () => validarCampo(regra));

  // "input": se já tem erro, volta a verificar enquanto se corrige, para a mensagem desaparecer logo
  campo.addEventListener("input", () => {
    if (campo.getAttribute("aria-invalid") === "true") {
      validarCampo(regra);
    }
  });
});

// "submit": verifica todos os campos. Se houver erros, não envia e vai para o primeiro.
document.querySelector("#formulario").addEventListener("submit", (evento) => {
  // filter() fica só com as regras dos campos errados (e validarCampo mostra as mensagens)
  const erradas = regras.filter((regra) => !validarCampo(regra));

  if (erradas.length > 0) {
    evento.preventDefault();
    document.querySelector("#" + erradas[0].id).focus();
  }
});
