<?php
// Mala Pronta · inc/header.php
// Cabeçalho igual em todas as páginas: logótipo, botão do modo escuro, botão "Menu" (telemóvel)
// e menu principal.
//
// Antes do require, cada página diz quem é:
//   $paginaAtual = 'packs';
//   require __DIR__ . '/inc/header.php';
// e o menu destaca essa opção (classe diferente + aria-current="page").
//   'index' → Início · 'packs' → Packs (packs.php e pack.php) · 'favoritos' → Favoritos
//   'quiz' → Quiz · 'mala' → A minha mala · 'estatisticas' → Estatísticas
//   'sobre' → Sobre nós · 'contactos' → Contactos
//
// As opções do menu estão num array e são escritas com foreach:
// para acrescentar uma página, basta acrescentar uma linha ao array.
// A opção Favoritos tem ainda, ao lado, o número de packs guardados (#contador-favoritos).
//
// Comportamento: js/menu.js (abrir e fechar o menu), js/modo-escuro.js (o botão ☾/☀)
// e js/favoritos.js (o número de favoritos). Por isso todas as páginas ligam estes três ficheiros.

$paginaAtual = $paginaAtual ?? '';

$classeAtiva  = 'bg-sky-100 text-sky-800 font-medium dark:bg-sky-900 dark:text-sky-100';
$classeNormal = 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-white';

// código da página => [endereço, texto do link]
$opcoesMenu = [
    'index'        => ['index.php', 'Início'],
    'packs'        => ['packs.php', 'Packs'],
    'favoritos'    => ['favoritos.php', 'Favoritos'],
    'quiz'         => ['quiz.php', 'Quiz'],
    'mala'         => ['mala.php', 'A minha mala'],
    'estatisticas' => ['estatisticas.php', 'Estatísticas'],
    'sobre'        => ['sobre.php', 'Sobre nós'],
    'contactos'    => ['contactos.php', 'Contactos'],
];
?>
<header class="bg-white border-b border-slate-200 dark:bg-slate-800 dark:border-slate-700">
  <div
    class="mx-auto max-w-6xl w-full px-4 py-4 flex flex-wrap items-center justify-between gap-x-4 gap-y-3"
  >
    <a href="index.php" class="flex items-center gap-2">
      <img src="imagens/logo.svg" alt="" class="w-9 h-9" />
      <span class="text-xl font-bold tracking-tight text-sky-900 dark:text-sky-100">Mala Pronta</span>
      <!-- O subtítulo só aparece no tablet (640 a 1023 px): no computador, o espaço é para o menu -->
      <span
        class="hidden sm:inline lg:hidden text-xs uppercase tracking-widest text-slate-500 dark:text-slate-400"
        >viagens à tua medida</span
      >
    </a>

    <!-- Botões: no telemóvel e no tablet ficam ao lado do logótipo; a partir de lg, o modo escuro passa para o fim -->
    <div class="flex items-center gap-2 lg:order-last">
      <!-- Modo escuro: o js/modo-escuro.js troca o ícone e o aria-pressed -->
      <button
        type="button"
        id="tema-botao"
        aria-pressed="false"
        aria-label="Modo escuro"
        title="Modo escuro"
        class="w-9 h-9 rounded border border-slate-300 grid place-items-center hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 dark:border-slate-600 dark:hover:bg-slate-700"
      >
        <span id="tema-icone" aria-hidden="true">☾</span>
      </button>
      <!-- Botão do menu: só visível até 1023 px (com 8 opções, o menu não cabia no tablet) -->
      <button
        type="button"
        id="menu-botao"
        aria-expanded="false"
        aria-controls="menu-principal"
        class="lg:hidden rounded border border-slate-300 px-3 py-1.5 text-sm font-medium hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 aria-expanded:bg-slate-900 aria-expanded:text-white aria-expanded:border-slate-900 dark:border-slate-600 dark:hover:bg-slate-700"
      >
        <span id="menu-icone" aria-hidden="true">☰</span> Menu
      </button>
    </div>

    <nav
      id="menu-principal"
      aria-label="Principal"
      class="hidden lg:block w-full lg:w-auto"
    >
      <ul
        class="flex flex-col lg:flex-row lg:items-center gap-1 text-sm border-t border-slate-200 pt-3 lg:border-0 lg:pt-0 dark:border-slate-700"
      >
        <?php foreach ($opcoesMenu as $codigo => [$endereco, $texto]): ?>
          <li>
            <a href="<?= $endereco ?>"
               class="block rounded px-3 lg:px-2 xl:px-3 py-1.5 <?= $paginaAtual === $codigo ? $classeAtiva : $classeNormal ?>"
               <?= $paginaAtual === $codigo ? 'aria-current="page"' : '' ?>><?= $texto ?><?php if ($codigo === 'favoritos'): ?>
                <!-- Número de packs guardados: começa em 0 e o js/favoritos.js põe o valor certo.
                     O "packs guardados" escondido (sr-only) é lido pelo leitor de ecrã: "Favoritos 2 packs guardados" -->
                <span class="ml-1 inline-block min-w-[1.25rem] rounded-full bg-red-100 px-1.5 text-center text-xs font-semibold text-red-700 dark:bg-red-950 dark:text-red-300"><span id="contador-favoritos">0</span><span class="sr-only"> packs guardados</span></span>
              <?php endif; ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </div>
</header>
