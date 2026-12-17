<?php
// Mala Pronta · mala.php · A minha mala (lista do que levar)
//
// O PHP escreve a lista: os grupos comuns a todas as viagens e um grupo para cada tipo de viagem
// (praia, cidade, aventura, cultura). Só o grupo do tipo escolhido fica visível.
// mala.php?tipo=aventura abre já com esse tipo (vem da página do pack e do resultado do quiz).
//
// Tudo o resto acontece no browser, com o js/mala.js:
//   - mostrar o grupo do tipo escolhido;
//   - marcar e desmarcar itens, e a barra de progresso;
//   - acrescentar (e retirar) itens próprios;
//   - guardar tudo no localStorage, para não se perder ao fechar a página.
// Não usa a base de dados: a lista é de cada pessoa e fica só no seu browser.

require __DIR__ . '/inc/funcoes.php';

// Itens que servem para qualquer viagem, por grupo
$itensBase = [
    'Documentos' => ['Cartão de cidadão ou passaporte', 'Cartão de embarque', 'Cartão Europeu de Seguro de Doença', 'Reserva do alojamento', 'Cartão bancário e algum dinheiro'],
    'Roupa'      => ['Roupa interior (1 por dia)', 'Meias', 'Pijama', 'Casaco leve', 'Calçado confortável'],
    'Higiene'    => ['Escova e pasta de dentes', 'Champô e gel de banho (até 100 ml)', 'Desodorizante', 'Medicamentos habituais'],
    'Tecnologia' => ['Telemóvel e carregador', 'Power bank', 'Auscultadores', 'Adaptador de tomada'],
];

// Itens de cada tipo de viagem (as chaves são as mesmas de TIPOS)
$itensTipo = [
    'praia'    => ['Fato de banho', 'Protetor solar', 'Óculos de sol', 'Chapéu', 'Toalha de praia', 'Chinelos'],
    'cidade'   => ['Mochila pequena', 'Guarda-chuva dobrável', 'Roupa para jantar fora', 'Passe de transportes'],
    'aventura' => ['Botas de caminhada', 'Casaco impermeável', 'Garrafa de água', 'Lanterna', 'Kit de primeiros socorros', 'Roupa térmica'],
    'cultura'  => ['Bilhetes de museus', 'Guia ou mapa da cidade', 'Lenço para visitar templos', 'Caderno de viagem'],
];

// O tipo que vem do endereço, se for válido; senão, praia
$tipoEscolhido = $_GET['tipo'] ?? '';
if (!array_key_exists($tipoEscolhido, TIPOS)) {
    $tipoEscolhido = 'praia';
}
?>
<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>A minha mala · Mala Pronta</title>
    <link rel="icon" href="imagens/logo.svg" type="image/svg+xml" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
    />
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="js/tema.js"></script>
    <link rel="stylesheet" href="css/mala.css" />
    <script src="js/menu.js" defer></script>
    <script src="js/modo-escuro.js" defer></script>
    <script src="js/favoritos.js" defer></script>
    <script src="js/mala.js" defer></script>
  </head>

  <body
    class="bg-slate-50 text-slate-900 font-['Poppins',sans-serif] antialiased min-h-screen flex flex-col dark:bg-slate-900 dark:text-slate-100"
  >
    <?php
    $paginaAtual = 'mala';
    require __DIR__ . '/inc/header.php';
    ?>

    <main class="flex-1 mx-auto max-w-6xl w-full px-4 py-8 flex flex-col gap-6">
      <div class="flex flex-col gap-1">
        <h1 class="font-bold tracking-tight text-sky-950 text-3xl sm:text-4xl dark:text-sky-100">A minha mala</h1>
        <p class="text-slate-600 dark:text-slate-300">
          Escolhe o tipo de viagem e vai marcando o que já está na mala. A lista fica guardada neste browser.
        </p>
      </div>

      <!-- Tipo de viagem: botões de rádio com o aspeto de botões (css/mala.css) -->
      <fieldset id="tipo-mala" class="flex flex-col gap-2">
        <legend class="text-sm font-medium mb-2">Para que tipo de viagem?</legend>
        <div class="flex flex-wrap gap-2">
          <?php foreach (TIPOS as $valor => $nomeTipo): ?>
            <label class="tipo">
              <input type="radio" name="tipo" value="<?= $valor ?>" <?= $valor === $tipoEscolhido ? 'checked' : '' ?> />
              <?= $nomeTipo ?>
            </label>
          <?php endforeach; ?>
        </div>
      </fieldset>

      <!-- Progresso: o <progress> é a barra; o texto ao lado diz quantos itens faltam -->
      <div id="progresso-mala" class="flex flex-col gap-2">
        <div class="flex items-baseline justify-between gap-2 text-sm">
          <span id="texto-progresso">0 itens na mala</span>
          <span id="percentagem" class="font-bold">0%</span>
        </div>
        <progress id="barra-progresso" max="100" value="0" aria-labelledby="texto-progresso"></progress>
      </div>

      <div id="grupos-mala" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($itensBase as $grupo => $itens): ?>
          <section class="grupo">
            <h2><?= $grupo ?></h2>
            <ul>
              <?php foreach ($itens as $item): ?>
                <li><label><input type="checkbox" value="<?= htmlspecialchars($item) ?>" /> <span><?= htmlspecialchars($item) ?></span></label></li>
              <?php endforeach; ?>
            </ul>
          </section>
        <?php endforeach; ?>

        <!-- Um grupo por tipo de viagem; data-tipo diz a que tipo pertence.
             O PHP esconde (hidden) os que não são do tipo escolhido; depois é o js/mala.js que troca. -->
        <?php foreach ($itensTipo as $tipo => $itens): ?>
          <section class="grupo grupo-tipo" data-tipo="<?= $tipo ?>" <?= $tipo === $tipoEscolhido ? '' : 'hidden' ?>>
            <h2>Para a <?= mb_strtolower(TIPOS[$tipo]) ?></h2>
            <ul>
              <?php foreach ($itens as $item): ?>
                <li><label><input type="checkbox" value="<?= htmlspecialchars($item) ?>" /> <span><?= htmlspecialchars($item) ?></span></label></li>
              <?php endforeach; ?>
            </ul>
          </section>
        <?php endforeach; ?>

        <!-- Os itens acrescentados por cada pessoa: a lista é escrita pelo js/mala.js -->
        <section class="grupo" aria-labelledby="t-meus-itens">
          <h2 id="t-meus-itens">Os meus itens</h2>
          <p id="sem-itens" class="text-sm text-slate-500 dark:text-slate-400">Ainda não acrescentaste nada.</p>
          <ul id="itens-extra"></ul>
          <form id="form-acrescentar" class="flex gap-2 pt-2">
            <label for="novo-item" class="sr-only">Novo item</label>
            <input id="novo-item" name="item" type="text" maxlength="60" required placeholder="ex.: Livro para o avião" class="campo" />
            <button type="submit" class="shrink-0 rounded bg-sky-700 text-white text-sm font-semibold px-3 py-2 hover:bg-sky-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-sky-600">Acrescentar</button>
          </form>
        </section>
      </div>

      <button type="button" id="limpar-mala" class="self-start text-sm font-medium text-red-700 hover:underline dark:text-red-400">
        Recomeçar a lista deste tipo de viagem
      </button>
    </main>

    <?php require __DIR__ . '/inc/footer.php'; ?>
  </body>
</html>
