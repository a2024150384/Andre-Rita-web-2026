// Modo escuro (parte 1 de 2): aplicar o tema ANTES de a página aparecer
//
// Este ficheiro é o único ligado SEM defer, logo a seguir ao script do Tailwind:
//   <script src="https://cdn.tailwindcss.com/3.4.17"></script>
//   <script src="js/tema.js"></script>
// Se esperasse pelo fim da página (defer), a página aparecia primeiro clara
// e só depois ficava escura: um "piscar" de branco a cada clique no menu.
//
// O botão que muda o tema está em js/modo-escuro.js (esse já com defer).

// 1. Dizer ao Tailwind que as classes dark: só valem quando o <html> tem a classe "dark"
//    (sem isto, o Tailwind seguia o tema do sistema operativo e o botão não servia de nada)
tailwind.config = {
  darkMode: "class",
};

// 2. Se a escolha guardada for "escuro", pôr já a classe "dark" no <html>
//    (o try evita um erro se o browser não deixar usar o localStorage)
try {
  if (localStorage.getItem("tema") === "escuro") {
    document.documentElement.classList.add("dark");
  }
} catch (erro) {
  // sem localStorage, fica o modo claro
}
