<?php
// Mala Pronta · sobre.php · Sobre nós
// Página quase só de conteúdo: a história da agência, como trabalhamos e a equipa.
// Da base de dados vem apenas o número de packs, para estar sempre certo
// quando se acrescentam packs (antes estava escrito à mão: 9).

$totalPacks = null; // fica null se a base não existir: nesse caso não se mostra o número

try {
    require __DIR__ . '/bd/ligacao.php';
    // fetchColumn(): o valor da 1.ª coluna da 1.ª linha, o próprio número
    $totalPacks = (int) $bd->query('SELECT COUNT(*) FROM packs')->fetchColumn();
} catch (RuntimeException $e) {
    // Sem base, a página continua a funcionar, só sem este número
}
?>
<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sobre nós · Mala Pronta</title>
    <link rel="icon" href="imagens/logo.svg" type="image/svg+xml" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
    />
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="js/tema.js"></script>
    <link rel="stylesheet" href="css/sobre.css" />
    <script src="js/menu.js" defer></script>
    <script src="js/modo-escuro.js" defer></script>
    <script src="js/favoritos.js" defer></script>
  </head>

  <body
    class="bg-slate-50 text-slate-900 font-['Poppins',sans-serif] antialiased min-h-screen flex flex-col dark:bg-slate-900 dark:text-slate-100"
  >
    <?php
    $paginaAtual = 'sobre';
    require __DIR__ . '/inc/header.php';
    ?>

    <main class="flex-1 mx-auto max-w-6xl w-full px-4 py-8 flex flex-col gap-12">

      <section aria-labelledby="t-sobre" class="grid gap-8 lg:grid-cols-2 lg:items-center">
        <div class="flex flex-col gap-4">
          <span class="self-start rounded-full bg-orange-100 text-orange-800 text-xs font-semibold uppercase tracking-widest px-3 py-1">Desde 2019, em Coimbra</span>
          <h1 id="t-sobre" class="font-bold tracking-tight text-sky-950 text-3xl sm:text-4xl dark:text-sky-100">Viagens à tua medida</h1>
          <p class="text-slate-700 dark:text-slate-300">
            A Mala Pronta nasceu de uma ideia simples: planear uma viagem não devia começar por horas de pesquisa.
            Começa por três perguntas: quanto queres gastar, quantos dias tens e o que gostas de fazer.
          </p>
          <p class="text-slate-700 dark:text-slate-300">
            A partir daí, mostramos os packs que se encaixam e tratamos do resto: voo, alojamento e tudo o que vem incluído.
          </p>
        </div>

        <!-- Números: 2 colunas no telemóvel, 4 no tablet, 2 outra vez ao lado do texto no computador -->
        <ul id="numeros" class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-2 gap-3">
          <?php if ($totalPacks !== null): ?>
            <li><strong><?= $totalPacks ?></strong><span>packs prontos, com voo e alojamento</span></li>
          <?php endif; ?>
          <li><strong>4</strong><span>continentes: Europa, África, América e Ásia</span></li>
          <li><strong>24 h</strong><span>para responder a um pedido</span></li>
          <li><strong>4,9★</strong><span>média das opiniões dos clientes</span></li>
        </ul>
      </section>

      <section aria-labelledby="t-historia" class="flex flex-col gap-4">
        <h2 id="t-historia" class="font-bold tracking-tight text-sky-950 text-2xl dark:text-sky-100">A nossa história</h2>
        <ol id="linha-tempo">
          <li>
            <time datetime="2019">2019</time>
            <p>Abrimos uma pequena agência na Baixa de Coimbra, com cinco destinos na Europa.</p>
          </li>
          <li>
            <time datetime="2021">2021</time>
            <p>Lançámos os packs prontos: voo e alojamento num só preço, sem surpresas no fim.</p>
          </li>
          <li>
            <time datetime="2024">2024</time>
            <p>Chegámos a África e à América, com Marraquexe, a Ilha do Sal e Nova Iorque.</p>
          </li>
          <li>
            <time datetime="2026">2026</time>
            <p>Novo site, com pedidos de informação online, o quiz “Que viajante és tu?” e a lista “A minha mala”.</p>
          </li>
        </ol>
      </section>

      <section aria-labelledby="t-valores" class="flex flex-col gap-4">
        <h2 id="t-valores" class="font-bold tracking-tight text-sky-950 text-2xl dark:text-sky-100">Como trabalhamos</h2>
        <div class="grid gap-4 md:grid-cols-3">
          <div class="cartao">
            <h3 class="font-semibold">Preço claro</h3>
            <p class="text-sm text-slate-600 dark:text-slate-300">O preço que vês já inclui o voo e o alojamento. Sem surpresas no fim.</p>
          </div>
          <div class="cartao">
            <h3 class="font-semibold">Sem pressas</h3>
            <p class="text-sm text-slate-600 dark:text-slate-300">O pedido de informações não te compromete: recebes a proposta e decides depois.</p>
          </div>
          <div class="cartao">
            <h3 class="font-semibold">Sempre contactáveis</h3>
            <p class="text-sm text-slate-600 dark:text-slate-300">Durante a viagem tens um número de apoio disponível 24 horas.</p>
          </div>
        </div>
      </section>

      <section aria-labelledby="t-equipa" class="flex flex-col gap-4">
        <h2 id="t-equipa" class="font-bold tracking-tight text-sky-950 text-2xl dark:text-sky-100">A equipa</h2>
        <ul class="grid gap-4 sm:grid-cols-2 lg:max-w-3xl">
          <li class="cartao membro">
            <!-- As iniciais fazem de fotografia; aria-hidden porque o nome já está escrito ao lado -->
            <span class="avatar avatar-azul" aria-hidden="true">AA</span>
            <div>
              <h3 class="font-semibold">André Alves</h3>
              <p class="text-sm text-slate-600 dark:text-slate-300">Planeamento de viagens</p>
            </div>
          </li>
          <li class="cartao membro">
            <span class="avatar avatar-laranja" aria-hidden="true">RP</span>
            <div>
              <h3 class="font-semibold">Rita Pereira</h3>
              <p class="text-sm text-slate-600 dark:text-slate-300">Apoio ao cliente</p>
            </div>
          </li>
        </ul>
      </section>

      <section
        class="rounded-2xl bg-gradient-to-r from-sky-100 to-orange-100 px-6 py-10 text-center flex flex-col items-center gap-4 dark:from-sky-950 dark:to-slate-800"
      >
        <h2 class="font-bold tracking-tight text-sky-950 text-2xl dark:text-sky-100">Tens uma pergunta?</h2>
        <a href="contactos.php" class="rounded bg-orange-400 text-orange-950 font-semibold px-5 py-2.5 hover:bg-orange-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-sky-600">Fala connosco</a>
      </section>
    </main>

    <?php require __DIR__ . '/inc/footer.php'; ?>
  </body>
</html>
