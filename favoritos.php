<?php
// Mala Pronta · favoritos.php · Os meus favoritos
//
// Os favoritos estão guardados no localStorage do browser, e o PHP não consegue lá chegar:
// o localStorage só existe no browser, o PHP corre no servidor.
// Por isso o trabalho divide-se em dois:
//   1. O PHP lê TODOS os packs da base e escreve um cartão para cada um
//      (o mesmo cartão da página Packs: inc/cartao-pack.php).
//   2. O js/favoritos.js lê a lista do localStorage e esconde os cartões que não estão lá.
//      Se não sobrar nenhum, mostra a mensagem #sem-favoritos, com o link para packs.php.
//      Tirar o coração a um pack aqui faz o cartão desaparecer logo.
//
// A lista começa escondida (hidden) e é o JavaScript que a mostra, já filtrada:
// assim não se veem os packs todos durante um instante antes de o filtro correr.
//
// CSS: o cartão é o mesmo da página Packs, por isso esta página usa também o css/packs.css
// (onde está o aspeto do cartão). O css/favoritos.css tem só o que é desta página.

require __DIR__ . '/inc/funcoes.php';

$erroBd = '';
$packs  = [];

try {
    require __DIR__ . '/bd/ligacao.php';
    // Sem valores vindos do utilizador: basta query()
    $packs = $bd->query('SELECT codigo, nome, destino, pais, tipo, dias, preco, resumo, inclui, foto_alt
                         FROM packs
                         ORDER BY preco, id')->fetchAll();
} catch (RuntimeException $e) { // apanha também PDOException (é subclasse)
    $erroBd = $e->getMessage();
}
?>
<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Os meus favoritos · Mala Pronta</title>
    <link rel="icon" href="imagens/logo.svg" type="image/svg+xml" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
    />
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="js/tema.js"></script>
    <link rel="stylesheet" href="css/packs.css" />
    <link rel="stylesheet" href="css/favoritos.css" />
    <script src="js/menu.js" defer></script>
    <script src="js/modo-escuro.js" defer></script>
    <script src="js/favoritos.js" defer></script>
  </head>

  <body
    class="bg-slate-50 text-slate-900 font-['Poppins',sans-serif] antialiased min-h-screen flex flex-col dark:bg-slate-900 dark:text-slate-100"
  >
    <?php
    $paginaAtual = 'favoritos';
    require __DIR__ . '/inc/header.php';
    ?>

    <main class="flex-1 mx-auto max-w-6xl w-full px-4 py-8 flex flex-col gap-6">
      <div class="flex flex-col gap-1">
        <h1 class="font-bold tracking-tight text-sky-950 text-3xl sm:text-4xl dark:text-sky-100">Os meus favoritos</h1>
        <p class="text-slate-600 dark:text-slate-300">
          Os packs que marcaste com <span class="text-red-600" aria-hidden="true">♥</span><span class="sr-only">o coração</span>.
          Ficam guardados neste browser.
        </p>
      </div>

      <?php if ($erroBd !== ''): ?>
        <p class="rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
          <?= htmlspecialchars($erroBd) ?>
        </p>
      <?php else: ?>
        <!-- Sem favoritos: o js/favoritos.js mostra esta caixa quando não sobra nenhum cartão -->
        <div id="sem-favoritos" hidden role="status">
          <p class="text-4xl text-slate-300 dark:text-slate-600" aria-hidden="true">♥</p>
          <p class="font-semibold text-lg">Ainda não tens packs guardados.</p>
          <p class="text-slate-600 dark:text-slate-300">Carrega no coração de um pack para o guardares aqui.</p>
          <a href="packs.php" class="rounded bg-orange-400 text-orange-950 font-semibold px-5 py-2.5 hover:bg-orange-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-sky-600">Ver os packs</a>
        </div>

        <!-- Sem JavaScript não há como ler o localStorage -->
        <noscript>
          <p class="rounded border border-slate-200 bg-white px-4 py-3 text-sm">
            Para veres os teus favoritos, ativa o JavaScript no browser.
          </p>
        </noscript>

        <!-- data-so-favoritos: diz ao js/favoritos.js que aqui o filtro está sempre ligado.
             id="lista-packs": para o cartão ter o mesmo aspeto da página Packs (css/packs.css). -->
        <ul id="lista-packs" data-so-favoritos hidden class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
          <?php foreach ($packs as $pack): ?>
            <?php require __DIR__ . '/inc/cartao-pack.php'; ?>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </main>

    <?php require __DIR__ . '/inc/footer.php'; ?>
  </body>
</html>
