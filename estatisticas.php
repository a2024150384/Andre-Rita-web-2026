<?php
// Mala Pronta · estatisticas.php · Estatísticas dos packs e dos pedidos
//
// Esta página não lê a base de dados: traz só os títulos e as listas vazias.
// Os números vêm em JSON de api/estatisticas.php, e é o js/estatisticas.js que os vai buscar
// com fetch() e desenha os cartões, as conclusões e as barras.
?>
<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Estatísticas · Mala Pronta</title>
    <link rel="icon" href="imagens/logo.svg" type="image/svg+xml" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
    />
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="js/tema.js"></script>
    <link rel="stylesheet" href="css/estatisticas.css" />
    <script src="js/menu.js" defer></script>
    <script src="js/modo-escuro.js" defer></script>
    <script src="js/favoritos.js" defer></script>
    <script src="js/estatisticas.js" defer></script>
  </head>

  <body
    class="bg-slate-50 text-slate-900 font-['Poppins',sans-serif] antialiased min-h-screen flex flex-col dark:bg-slate-900 dark:text-slate-100"
  >
    <?php
    $paginaAtual = 'estatisticas';
    require __DIR__ . '/inc/header.php';
    ?>

    <main class="flex-1 mx-auto max-w-6xl w-full px-4 py-8 flex flex-col gap-6">
      <div class="flex flex-col gap-1">
        <h1 class="font-bold tracking-tight text-sky-950 text-3xl sm:text-4xl dark:text-sky-100">Estatísticas</h1>
        <p class="text-slate-600 dark:text-slate-300">Os packs e os pedidos da Mala Pronta em números.</p>
      </div>

      <!-- "A carregar..." enquanto se espera; a mensagem de erro se o fetch falhar -->
      <p id="estado" role="status" class="text-slate-600 dark:text-slate-300">A carregar...</p>

      <!-- Escondido até os dados chegarem. As listas estão vazias: é o js/estatisticas.js que as preenche -->
      <div id="conteudo" class="flex flex-col gap-6" hidden>
        <ul id="totais" class="grid grid-cols-2 lg:grid-cols-4 gap-3"></ul>

        <section id="conclusoes" aria-labelledby="t-conclusoes" class="caixa">
          <h2 id="t-conclusoes" class="font-bold tracking-tight text-sky-950 text-xl dark:text-sky-100">Conclusões</h2>
          <ul id="lista-conclusoes"></ul>
        </section>

        <div class="grid gap-6 lg:grid-cols-2 items-start">
          <section aria-labelledby="t-top" class="caixa">
            <h2 id="t-top" class="font-bold tracking-tight text-sky-950 text-xl dark:text-sky-100">Top 5 packs</h2>
            <p class="text-sm text-slate-600 dark:text-slate-300">Os packs com mais pedidos.</p>
            <ul id="barras-top" class="barras"></ul>
          </section>

          <section aria-labelledby="t-tipo" class="caixa">
            <h2 id="t-tipo" class="font-bold tracking-tight text-sky-950 text-xl dark:text-sky-100">Procura e oferta por tipo</h2>
            <p class="text-sm text-slate-600 dark:text-slate-300">Quantos pedidos tem cada tipo de viagem e quantos packs temos desse tipo.</p>
            <ul id="barras-tipo" class="barras"></ul>
          </section>

          <section aria-labelledby="t-mes" class="caixa">
            <h2 id="t-mes" class="font-bold tracking-tight text-sky-950 text-xl dark:text-sky-100">Pedidos por mês da viagem</h2>
            <p class="text-sm text-slate-600 dark:text-slate-300">Quando é que as pessoas querem viajar.</p>
            <ul id="barras-mes" class="barras"></ul>
          </section>

          <section aria-labelledby="t-grupo" class="caixa">
            <h2 id="t-grupo" class="font-bold tracking-tight text-sky-950 text-xl dark:text-sky-100">Tamanho do grupo</h2>
            <p class="text-sm text-slate-600 dark:text-slate-300">Quantas pessoas vão em cada pedido.</p>
            <ul id="barras-grupo" class="barras"></ul>
          </section>
        </div>

        <section aria-labelledby="t-sem" class="caixa">
          <h2 id="t-sem" class="font-bold tracking-tight text-sky-950 text-xl dark:text-sky-100">Packs sem pedidos</h2>
          <ul id="sem-pedidos"></ul>
        </section>

        <p class="text-xs text-slate-500 dark:text-slate-400">Dados de exemplo (simulados) para demonstração. O valor estimado é o preço por pessoa × o número de pessoas de cada pedido.</p>
      </div>
    </main>

    <?php require __DIR__ . '/inc/footer.php'; ?>
  </body>
</html>
