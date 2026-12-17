<?php
// Mala Pronta · quiz.php · Quiz "Que viajante és tu?"
//
// 5 perguntas, cada uma com 4 respostas (botões de rádio). Cada resposta vale um tipo de viagem:
// praia, cidade, aventura ou cultura (os mesmos tipos da tabela packs).
//
// De cima a baixo:
//   1. As perguntas e os perfis estão em arrays PHP: o HTML do formulário é escrito com foreach.
//   2. O formulário envia por GET para esta página (quiz.php?respostas[1]=praia&respostas[2]=…).
//      É GET porque responder ao quiz não altera nada na base: só lê.
//   3. O PHP valida as respostas, conta 1 ponto por tipo e escolhe o tipo com mais pontos.
//      Em caso de empate, ganha o que aparece primeiro no array TIPOS (praia, cidade, aventura, cultura).
//   4. Vai à base buscar um pack desse tipo (com prepare() e :tipo): primeiro os de destaque,
//      depois o mais barato. Mostra o perfil e o pack sugerido.

require __DIR__ . '/inc/funcoes.php';

// Cada pergunta: o texto e as respostas, com o tipo de viagem como chave.
// As respostas estão por ordens diferentes, para não ser sempre a 1.ª a valer "praia".
$perguntas = [
    1 => [
        'texto'  => 'É sábado de manhã nas férias. O que te apetece?',
        'opcoes' => [
            'cidade'   => 'Um café numa esplanada e passear pelas ruas',
            'praia'    => 'Toalha estendida e um livro à beira-mar',
            'cultura'  => 'Visitar um museu ou um monumento antigo',
            'aventura' => 'Acordar cedo para subir a um miradouro',
        ],
    ],
    2 => [
        'texto'  => 'Que fotografia não pode faltar no teu telemóvel?',
        'opcoes' => [
            'aventura' => 'Uma paisagem que parece de outro planeta',
            'cultura'  => 'Um templo, uma catedral ou um mercado antigo',
            'praia'    => 'O pôr do sol sobre o mar',
            'cidade'   => 'A cidade iluminada à noite',
        ],
    ],
    3 => [
        'texto'  => 'O que levas sempre na mochila?',
        'opcoes' => [
            'praia'    => 'Protetor solar e fato de banho',
            'aventura' => 'Botas e um casaco impermeável',
            'cidade'   => 'Um mapa com os bairros a visitar',
            'cultura'  => 'Um guia com a história do sítio',
        ],
    ],
    4 => [
        'texto'  => 'Ao jantar, preferes…',
        'opcoes' => [
            'cultura'  => 'O prato típico, numa casa onde vão os locais',
            'cidade'   => 'O restaurante da moda que viste online',
            'aventura' => 'Qualquer coisa, desde que seja depois de um dia cheio',
            'praia'    => 'Peixe grelhado com os pés na areia',
        ],
    ],
    5 => [
        'texto'  => 'Que recordação trazes para casa?',
        'opcoes' => [
            'aventura' => 'Uma pedra do topo do trilho',
            'praia'    => 'Uma concha e um bom bronzeado',
            'cultura'  => 'Uma peça de artesanato feita à mão',
            'cidade'   => 'Os sacos das lojas onde fizeste compras',
        ],
    ],
];

// O perfil que corresponde a cada tipo de viagem
$perfis = [
    'praia'    => ['nome' => 'O descontraído',      'texto' => 'Para ti, férias é sinónimo de sol, mar e tempo sem relógio.'],
    'cidade'   => ['nome' => 'O explorador urbano', 'texto' => 'Gostas de andar a pé, descobrir bairros e provar tudo o que a cidade tem.'],
    'aventura' => ['nome' => 'O aventureiro',       'texto' => 'Preferes trilhos a filas e paisagens a montras. Quanto mais natureza, melhor.'],
    'cultura'  => ['nome' => 'O curioso',           'texto' => 'Viajas para perceber os sítios: a história, as tradições e as pessoas.'],
];

$erroBd    = '';
$erro      = '';
$respostas = [];    // as respostas válidas: [1 => 'praia', 2 => 'cidade', …]
$tipo      = null;  // o tipo vencedor, quando há resultado
$sugestao  = false; // o pack sugerido (fetch() devolve false se não houver nenhum)

if (isset($_GET['respostas'])) {
    // Vem como array por causa dos [] no name="respostas[1]".
    // Se alguém escrever ?respostas=abc no endereço, não é array: trata-se como vazio.
    $enviadas = is_array($_GET['respostas']) ? $_GET['respostas'] : [];

    // Começa tudo com 0 pontos: ['praia' => 0, 'cidade' => 0, 'aventura' => 0, 'cultura' => 0]
    $pontos = array_fill_keys(array_keys(TIPOS), 0);

    foreach ($perguntas as $numero => $pergunta) {
        $resposta = $enviadas[$numero] ?? '';
        // Só conta se for uma das opções desta pergunta (protege contra valores inventados)
        if (is_string($resposta) && isset($pergunta['opcoes'][$resposta])) {
            $respostas[$numero] = $resposta;
            $pontos[$resposta]++;
        }
    }

    $faltam = count($perguntas) - count($respostas);
    if ($faltam > 0) {
        $erro = $faltam === 1
            ? 'Falta 1 pergunta por responder. Responde a todas para veres o teu perfil.'
            : "Faltam $faltam perguntas por responder. Responde a todas para veres o teu perfil.";
    } else {
        // max() dá a maior pontuação; array_search() dá a 1.ª chave com essa pontuação
        $tipo = array_search(max($pontos), $pontos);

        try {
            require __DIR__ . '/bd/ligacao.php';
            // ORDER BY destaque DESC: os packs em destaque (1) vêm antes dos outros (0)
            $consulta = $bd->prepare('SELECT codigo, nome, destino, pais, tipo, dias, preco, resumo, foto_alt
                                      FROM packs
                                      WHERE tipo = :tipo
                                      ORDER BY destaque DESC, preco
                                      LIMIT 1');
            $consulta->execute(['tipo' => $tipo]);
            $sugestao = $consulta->fetch();
        } catch (RuntimeException $e) { // apanha também PDOException (é subclasse)
            $erroBd = $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= $tipo ? 'O teu perfil' : 'Que viajante és tu?' ?> · Mala Pronta</title>
    <link rel="icon" href="imagens/logo.svg" type="image/svg+xml" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
    />
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="js/tema.js"></script>
    <link rel="stylesheet" href="css/quiz.css" />
    <script src="js/menu.js" defer></script>
    <script src="js/modo-escuro.js" defer></script>
    <script src="js/favoritos.js" defer></script>
  </head>

  <body
    class="bg-slate-50 text-slate-900 font-['Poppins',sans-serif] antialiased min-h-screen flex flex-col dark:bg-slate-900 dark:text-slate-100"
  >
    <?php
    $paginaAtual = 'quiz';
    require __DIR__ . '/inc/header.php';
    ?>

    <main class="flex-1 mx-auto max-w-3xl w-full px-4 py-8 flex flex-col gap-6">

      <?php if ($tipo !== null): ?>
        <!-- RESULTADO -->
        <section aria-labelledby="t-perfil" class="flex flex-col gap-6">
          <div id="perfil" class="flex flex-col gap-3">
            <p class="text-sm text-slate-500 dark:text-slate-400">O teu perfil de viajante</p>
            <h1 id="t-perfil" class="font-bold tracking-tight text-sky-950 text-3xl sm:text-4xl dark:text-sky-100"><?= $perfis[$tipo]['nome'] ?></h1>
            <p class="text-lg text-slate-700 dark:text-slate-300"><?= $perfis[$tipo]['texto'] ?></p>
            <p class="text-sm text-slate-600 dark:text-slate-300">
              As tuas viagens são de
              <span class="rounded-full <?= classesTipo($tipo) ?> text-xs font-semibold px-2 py-0.5"><?= TIPOS[$tipo] ?></span>
            </p>
          </div>

          <?php if ($erroBd !== ''): ?>
            <p class="rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
              <?= htmlspecialchars($erroBd) ?>
            </p>
          <?php elseif ($sugestao !== false): ?>
            <h2 class="font-bold tracking-tight text-sky-950 text-xl dark:text-sky-100">O pack que te sugerimos</h2>
            <article id="sugestao">
              <?php $foto = caminhoFoto($sugestao, 'mini'); ?>
              <?php if ($foto !== ''): ?>
                <img
                  src="<?= htmlspecialchars($foto) ?>"
                  alt="<?= htmlspecialchars($sugestao['foto_alt']) ?>"
                  width="400"
                  height="300"
                />
              <?php else: ?>
                <!-- Ainda sem fotografia: um fundo cinzento com o tamanho da imagem -->
                <div class="sem-foto" aria-hidden="true"></div>
              <?php endif; ?>
              <div class="p-4 sm:p-5 flex flex-col gap-2">
                <h3 class="font-semibold text-lg leading-tight"><?= htmlspecialchars($sugestao['nome']) ?></h3>
                <p class="text-sm text-slate-500 dark:text-slate-400"><?= htmlspecialchars($sugestao['destino']) ?>, <?= htmlspecialchars($sugestao['pais']) ?> · <?= $sugestao['dias'] ?> dias</p>
                <p class="text-sm text-slate-700 dark:text-slate-300"><?= htmlspecialchars($sugestao['resumo']) ?></p>
                <p class="text-sky-800 font-bold dark:text-sky-300"><?= $sugestao['preco'] ?> € <span class="text-xs font-normal text-slate-500 dark:text-slate-400">por pessoa</span></p>
                <a href="pack.php?id=<?= urlencode($sugestao['codigo']) ?>" class="self-start rounded bg-orange-400 text-orange-950 font-semibold px-4 py-2 hover:bg-orange-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-sky-600">Ver o pack</a>
              </div>
            </article>
          <?php else: ?>
            <p class="text-slate-600 dark:text-slate-300">De momento não temos nenhum pack deste tipo. Fala connosco e preparamos um à tua medida.</p>
          <?php endif; ?>

          <div class="flex flex-wrap gap-x-6 gap-y-2 text-sm font-medium">
            <a href="packs.php?tipo=<?= urlencode($tipo) ?>" class="text-sky-700 hover:underline dark:text-sky-300">Ver todos os packs de <?= mb_strtolower(TIPOS[$tipo]) ?></a>
            <a href="mala.php?tipo=<?= urlencode($tipo) ?>" class="text-sky-700 hover:underline dark:text-sky-300">Preparar a mala</a>
            <a href="quiz.php" class="text-sky-700 hover:underline dark:text-sky-300">Repetir o quiz</a>
          </div>
        </section>

      <?php else: ?>
        <!-- PERGUNTAS -->
        <div class="flex flex-col gap-1">
          <h1 class="font-bold tracking-tight text-sky-950 text-3xl sm:text-4xl dark:text-sky-100">Que viajante és tu?</h1>
          <p class="text-slate-600 dark:text-slate-300">
            Responde a <?= count($perguntas) ?> perguntas rápidas e descobre o teu perfil e o pack ideal para ti.
          </p>
        </div>

        <form id="quiz" action="quiz.php" method="get" class="flex flex-col gap-6">
          <?php if ($erro !== ''): ?>
            <p class="rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
              <?= htmlspecialchars($erro) ?>
            </p>
          <?php endif; ?>

          <?php foreach ($perguntas as $numero => $pergunta): ?>
            <!-- Um fieldset por pergunta: o legend é lido pelo leitor de ecrã antes de cada resposta -->
            <fieldset class="pergunta">
              <legend>
                <span class="numero"><?= $numero ?>/<?= count($perguntas) ?></span>
                <?= $pergunta['texto'] ?>
              </legend>
              <div class="grid gap-2 sm:grid-cols-2">
                <?php foreach ($pergunta['opcoes'] as $valor => $texto): ?>
                  <!-- O mesmo name em todas as respostas da pergunta: só se pode escolher uma -->
                  <label class="opcao">
                    <input
                      type="radio"
                      name="respostas[<?= $numero ?>]"
                      value="<?= $valor ?>"
                      required
                      <?= ($respostas[$numero] ?? '') === $valor ? 'checked' : '' ?>
                    />
                    <span><?= $texto ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </fieldset>
          <?php endforeach; ?>

          <button type="submit" class="self-start rounded bg-orange-400 text-orange-950 font-semibold px-5 py-2.5 hover:bg-orange-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-sky-600">Ver o meu perfil</button>
        </form>
      <?php endif; ?>
    </main>

    <?php require __DIR__ . '/inc/footer.php'; ?>
  </body>
</html>
