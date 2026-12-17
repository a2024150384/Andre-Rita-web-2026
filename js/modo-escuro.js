// Modo escuro (parte 2 de 2): o botão ☾/☀ do cabeçalho
// Cada clique troca a classe "dark" do <html> e guarda a escolha no localStorage,
// com a chave "tema" ("claro" ou "escuro"). Ao abrir outra página, o js/tema.js lê essa escolha.

const temaBotao = document.querySelector("#tema-botao");
const temaIcone = document.querySelector("#tema-icone");

// Põe o botão de acordo com o tema atual: no modo escuro mostra o sol (para voltar ao claro)
function mostrarTema() {
  const escuro = document.documentElement.classList.contains("dark");
  temaBotao.setAttribute("aria-pressed", escuro ? "true" : "false");
  temaIcone.textContent = escuro ? "☀" : "☾";
}

temaBotao.addEventListener("click", () => {
  // toggle() acrescenta a classe se não existir e tira-a se existir; devolve true se ficou
  const escuro = document.documentElement.classList.toggle("dark");
  try {
    localStorage.setItem("tema", escuro ? "escuro" : "claro");
  } catch (erro) {
    // sem localStorage, o tema muda só nesta página
  }
  mostrarTema();
});

mostrarTema();
