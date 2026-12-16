<?php
// Mala Pronta · index.php · Página inicial
//
// De cima a baixo:
//   1. Ler da base os packs em destaque (destaque = 1), do mais barato ao mais caro.
//   2. Mostrar a imagem principal, os packs em destaque (com foreach), "Como funciona" e as opiniões.
//
// Os cartões usam a miniatura da fotografia (imagens/packs/<codigo>-mini.jpg, criada por bd/criar-fotos.php),
// ou um fundo cinzento se ainda não existir (caminhoFoto() em inc/funcoes.php),
// e ligam à página de cada pack (pack.php?id=<codigo>).

require __DIR__ . '/inc/funcoes.php';

$erroBd = '';
$packs  = [];

try {
    require __DIR__ . '/bd/ligacao.php';
    // Sem valores vindos do utilizador: basta query() (não é preciso prepare())
    $packs = $bd->query('SELECT codigo, nome, destino, pais, tipo, dias, preco, foto_alt
                         FROM packs
                         WHERE destaque = 1
                         ORDER BY preco')->fetchAll();
} catch (RuntimeException $e) { // apanha também PDOException (é subclasse)
    $erroBd = $e->getMessage();
}
?>
<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mala Pronta · Packs de viagem</title>
    <link rel="icon" href="imagens/logo.svg" type="image/svg+xml" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
    />
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="js/tema.js"></script>
    <link rel="stylesheet" href="css/index.css" />
    <script src="js/menu.js" defer></script>
    <script src="js/modo-escuro.js" defer></script>
    <script src="js/favoritos.js" defer></script>
  </head>

  <body
    class="bg-slate-50 text-slate-900 font-['Poppins',sans-serif] antialiased min-h-screen flex flex-col dark:bg-slate-900 dark:text-slate-100"
  >
    <?php
    $paginaAtual = 'index';
    require __DIR__ . '/inc/header.php';
    ?>

    <main class="flex-1">
      <div id="img-principal">
        <img src="imagens/inicio.jpg" alt="Viajante com uma mala a ver um avião a descolar, numa sala de embarque ao amanhecer">
        <div class="txt-imagem">
          <span class="etiqueta">Agência de viagens</span>
          <h1>A tua próxima viagem começa aqui</h1>
          <p>
            Packs de viagem prontos, com voo e alojamento incluídos. Escolhe o
            destino, diz-nos quantas pessoas são e nós tratamos do resto.
          </p>
          <div class="flex flex-col sm:flex-row gap-3">
            <a href="packs.php" class="rounded bg-orange-400 text-orange-950 font-semibold px-5 py-2.5 hover:bg-orange-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-sky-600 text-center">Ver os packs</a>
            <a
              href="contactos.php"
              class="rounded border border-white/70 text-white font-semibold px-5 py-2.5 text-center hover:bg-white/10"
              >Falar connosco</a
            >
          </div>
        </div>
      </div>

      <div class="mx-auto max-w-6xl px-4 py-10 flex flex-col gap-12">
        <section aria-labelledby="t-destaques" class="flex flex-col gap-4">
          <div class="flex flex-wrap items-baseline justify-between gap-2">
            <h2 id="t-destaques" class="font-bold tracking-tight text-sky-950 text-2xl dark:text-sky-100">Packs mais procurados</h2>
            <a href="packs.php" class="text-sm font-medium text-sky-700 hover:underline dark:text-sky-300"
              >Ver todos</a
            >
          </div>

          <?php if ($erroBd !== ''): ?>
            <p class="rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
              <?= htmlspecialchars($erroBd) ?>
            </p>
          <?php endif; ?>

          <ul id="packs-destaque" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
          <?php foreach ($packs as $pack): ?>
          <li>
            <!-- relative: serve de referência ao coração (absolute top-2 right-2) -->
            <article
              class="relative h-full rounded-lg border border-slate-200 bg-white overflow-hidden flex flex-col hover:shadow-md transition-shadow dark:bg-slate-800 dark:border-slate-700"
            >
              <?php
              $foto = caminhoFoto($pack, 'mini');
              $linkPack = 'pack.php?id=' . urlencode($pack['codigo']);
              ?>
              <!-- A fotografia também é um link para a página do pack.
                   tabindex="-1" e aria-hidden: o teclado e o leitor de ecrã usam o link do título. -->
              <a href="<?= htmlspecialchars($linkPack) ?>" class="block hover:opacity-90" tabindex="-1" aria-hidden="true">
                <?php if ($foto !== ''): ?>
                  <img
                    src="<?= htmlspecialchars($foto) ?>"
                    alt="<?= htmlspecialchars($pack['foto_alt']) ?>"
                    width="400"
                    height="300"
                    loading="lazy"
                    class="w-full aspect-[4/3] object-cover bg-slate-200"
                  />
                <?php else: ?>
                  <!-- Ainda sem fotografia: um fundo cinzento com o tamanho da imagem -->
                  <div class="w-full aspect-[4/3] bg-slate-200 dark:bg-slate-700"></div>
                <?php endif; ?>
              </a>
              <?= botaoFavorito($pack, 'absolute top-2 right-2') ?>
              <div class="p-4 flex flex-col gap-2 flex-1">
                <span
                  class="self-start rounded-full <?= classesTipo($pack['tipo']) ?> text-xs font-semibold px-2 py-0.5"
                  ><?= TIPOS[$pack['tipo']] ?></span
                >
                <h3 class="font-semibold leading-tight">
                  <a href="<?= htmlspecialchars($linkPack) ?>" class="hover:underline"><?= htmlspecialchars($pack['nome']) ?></a>
                </h3>
                <p class="text-sm text-slate-500 dark:text-slate-400"><?= htmlspecialchars($pack['destino']) ?>, <?= htmlspecialchars($pack['pais']) ?> · <?= $pack['dias'] ?> dias</p>
                <p class="mt-auto pt-2 text-sky-800 font-bold dark:text-sky-300">
                  <?= $pack['preco'] ?> € <span class="text-xs font-normal text-slate-500 dark:text-slate-400">por pessoa</span>
                </p>
                <a
                  href="contactos.php?pack=<?= urlencode($pack['codigo']) ?>"
                  class="btn"
                  >Pedir informações</a
                >
              </div>
            </article>
          </li>
          <?php endforeach; ?>
          </ul>
        </section>

        <section aria-labelledby="t-como" class="flex flex-col gap-4">
          <h2 id="t-como" class="font-bold tracking-tight text-sky-950 text-2xl dark:text-sky-100">Como funciona</h2>
          <ol class="grid gap-4 md:grid-cols-3">
            <li class="rounded-lg border border-slate-200 bg-white p-5 flex flex-col gap-2 dark:bg-slate-800 dark:border-slate-700">
              <span
                class="w-8 h-8 rounded-full bg-orange-100 text-orange-800 font-bold grid place-items-center"
                >1</span
              >
              <h3 class="font-semibold">Escolhe um pack</h3>
              <p class="text-sm text-slate-600 dark:text-slate-300">Vê os packs e escolhe o que encaixa no teu orçamento.</p>
            </li>
            <li class="rounded-lg border border-slate-200 bg-white p-5 flex flex-col gap-2 dark:bg-slate-800 dark:border-slate-700">
              <span
                class="w-8 h-8 rounded-full bg-orange-100 text-orange-800 font-bold grid place-items-center"
                >2</span
              >
              <h3 class="font-semibold">Pede informações</h3>
              <p class="text-sm text-slate-600 dark:text-slate-300">Diz-nos quantas pessoas são e quando queres ir.</p>
            </li>
            <li class="rounded-lg border border-slate-200 bg-white p-5 flex flex-col gap-2 dark:bg-slate-800 dark:border-slate-700">
              <span
                class="w-8 h-8 rounded-full bg-orange-100 text-orange-800 font-bold grid place-items-center"
                >3</span
              >
              <h3 class="font-semibold">Faz a mala</h3>
              <p class="text-sm text-slate-600 dark:text-slate-300">Respondemos em 24 horas com tudo tratado.</p>
            </li>
          </ol>
        </section>

        <section aria-labelledby="t-opinioes" class="flex flex-col gap-4">
          <h2 id="t-opinioes" class="font-bold tracking-tight text-sky-950 text-2xl dark:text-sky-100">O que dizem os nossos clientes</h2>
          <ul class="grid gap-4 md:grid-cols-3">
            <li class="rounded-lg border border-slate-200 bg-white p-5 flex flex-col gap-2 dark:bg-slate-800 dark:border-slate-700">
              <p class="estrelas" role="img" aria-label="5 estrelas em 5">
                <span class="estrela"></span><span class="estrela"></span><span class="estrela"></span><span class="estrela"></span><span class="estrela"></span>
              </p>
              <p>A Mala Pronta organizou tudo e poupámos mais de 200 €.</p>
              <p class="mt-auto text-sm font-semibold text-slate-500 dark:text-slate-400">Marta, Porto</p>
            </li>
            <li class="rounded-lg border border-slate-200 bg-white p-5 flex flex-col gap-2 dark:bg-slate-800 dark:border-slate-700">
              <p class="estrelas" role="img" aria-label="5 estrelas em 5">
                <span class="estrela"></span><span class="estrela"></span><span class="estrela"></span><span class="estrela"></span><span class="estrela"></span>
              </p>
              <p>Encontrámos a viagem certa para o nosso orçamento em minutos.</p>
              <p class="mt-auto text-sm font-semibold text-slate-500 dark:text-slate-400">João, Lisboa</p>
            </li>
            <li class="rounded-lg border border-slate-200 bg-white p-5 flex flex-col gap-2 dark:bg-slate-800 dark:border-slate-700">
              <p class="estrelas" role="img" aria-label="5 estrelas em 5">
                <span class="estrela"></span><span class="estrela"></span><span class="estrela"></span><span class="estrela"></span><span class="estrela"></span>
              </p>
              <p>Atendimento simples e rápido. Já estamos a planear a próxima!</p>
              <p class="mt-auto text-sm font-semibold text-slate-500 dark:text-slate-400">Ana, Coimbra</p>
            </li>
          </ul>
        </section>

        <section
          class="rounded-2xl bg-gradient-to-r from-sky-100 to-orange-100 px-6 py-10 text-center flex flex-col items-center gap-4 dark:from-sky-950 dark:to-slate-800"
        >
          <h2 class="font-bold tracking-tight text-sky-950 text-2xl sm:text-3xl dark:text-sky-100">Pronto para a tua próxima aventura?</h2>
          <div class="flex flex-col sm:flex-row gap-3">
            <a href="packs.php" class="rounded bg-orange-400 text-orange-950 font-semibold px-5 py-2.5 hover:bg-orange-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-sky-600">Encontra o teu pack</a>
            <a href="quiz.php" class="rounded border border-sky-700 text-sky-800 font-semibold px-5 py-2.5 hover:bg-white/60 dark:border-sky-300 dark:text-sky-200 dark:hover:bg-white/10">Que viajante és tu?</a>
          </div>
        </section>
      </div>
    </main>

    <?php require __DIR__ . '/inc/footer.php'; ?>
  </body>
</html>
