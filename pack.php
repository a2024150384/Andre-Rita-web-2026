<?php
// Mala Pronta · pack.php · Página de um pack:  pack.php?id=roma
//
// De cima a baixo:
//   1. Ler o código do endereço ($_GET['id']).
//   2. Procurar o pack com esse código, com prepare() e o parâmetro :codigo.
//      O código vem do utilizador (qualquer pessoa pode escrever pack.php?id=xpto),
//      por isso NUNCA se cola no SQL: vai sempre como parâmetro.
//   3. Se existir, ler também o roteiro (as ideias para cada dia), ordenado pelo dia.
//   4. Se não existir, responder com o código HTTP 404 (Não encontrado) e uma mensagem.
//      O http_response_code() tem de vir ANTES de qualquer HTML: o código vai no cabeçalho da resposta.
//
// A fotografia é a versão grande (imagens/packs/<codigo>-grande.jpg, criada por bd/criar-fotos.php),
// ou um fundo cinzento se ainda não existir (caminhoFoto() em inc/funcoes.php).
// O bloco "O tempo agora" leva as coordenadas do pack em data-latitude e data-longitude:
// é o js/tempo.js que pergunta a temperatura à API Open-Meteo.
// O botão "Pedir informações" abre contactos.php?pack=<codigo>, com esse pack já escolhido.

require __DIR__ . '/inc/funcoes.php';

$erroBd  = '';
$pack    = false; // fetch() devolve false quando não encontra nenhuma linha
$roteiro = [];

$codigo = $_GET['id'] ?? '';

try {
    require __DIR__ . '/bd/ligacao.php';

    $consulta = $bd->prepare('SELECT * FROM packs WHERE codigo = :codigo');
    $consulta->execute(['codigo' => $codigo]);
    $pack = $consulta->fetch();

    if ($pack !== false) {
        $consulta = $bd->prepare('SELECT dia, texto FROM roteiro WHERE pack_id = :id ORDER BY dia');
        $consulta->execute(['id' => $pack['id']]);
        $roteiro = $consulta->fetchAll();
    }
} catch (RuntimeException $e) { // apanha também PDOException (é subclasse)
    $erroBd = $e->getMessage();
    http_response_code(500); // erro do servidor
}

if ($erroBd === '' && $pack === false) {
    http_response_code(404); // o pack não existe
}

// O "inclui" está guardado como texto separado por vírgulas; explode() transforma-o numa lista
$inclui = $pack ? explode(', ', $pack['inclui']) : [];

// Para o título do bloco do tempo: "Cairo e Luxor" → "Cairo" (as coordenadas são as da primeira cidade)
$cidadeTempo = $pack ? explode(' e ', $pack['destino'])[0] : '';

$titulo = $pack ? $pack['nome'] : 'Pack não encontrado';
?>
<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($titulo) ?> · Mala Pronta</title>
    <link rel="icon" href="imagens/logo.svg" type="image/svg+xml" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
    />
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="js/tema.js"></script>
    <link rel="stylesheet" href="css/pack.css" />
    <script src="js/menu.js" defer></script>
    <script src="js/modo-escuro.js" defer></script>
    <script src="js/favoritos.js" defer></script>
    <script src="js/tempo.js" defer></script>
  </head>

  <body
    class="bg-slate-50 text-slate-900 font-['Poppins',sans-serif] antialiased min-h-screen flex flex-col dark:bg-slate-900 dark:text-slate-100"
  >
    <?php
    $paginaAtual = 'packs'; // a página de um pack faz parte dos Packs
    require __DIR__ . '/inc/header.php';
    ?>

    <main class="flex-1 mx-auto max-w-6xl w-full px-4 py-8 flex flex-col gap-6">

      <?php if ($erroBd !== ''): ?>
        <p class="rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
          <?= htmlspecialchars($erroBd) ?>
        </p>

      <?php elseif ($pack === false): ?>
        <!-- 404: o código do endereço não corresponde a nenhum pack -->
        <div class="rounded-lg border border-slate-200 bg-white px-6 py-12 text-center flex flex-col items-center gap-4 dark:bg-slate-800 dark:border-slate-700">
          <p class="text-5xl font-bold text-sky-800 dark:text-sky-300">404</p>
          <h1 class="font-bold tracking-tight text-sky-950 text-2xl sm:text-3xl dark:text-sky-100">Pack não encontrado</h1>
          <p class="max-w-md text-slate-600 dark:text-slate-300">
            Este endereço não corresponde a nenhum pack. Pode ter sido mal escrito ou o pack já não estar disponível.
          </p>
          <a href="packs.php" class="rounded bg-orange-400 text-orange-950 font-semibold px-5 py-2.5 hover:bg-orange-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-sky-600">Ver todos os packs</a>
        </div>

      <?php else: ?>
        <!-- Caminho até esta página -->
        <nav aria-label="Caminho" class="text-sm text-slate-500 dark:text-slate-400">
          <ol class="flex flex-wrap gap-1">
            <li><a href="packs.php" class="text-sky-700 hover:underline dark:text-sky-300">Packs</a> <span aria-hidden="true">›</span></li>
            <li aria-current="page"><?= htmlspecialchars($pack['nome']) ?></li>
          </ol>
        </nav>

        <div class="flex flex-col gap-2">
          <span class="self-start rounded-full <?= classesTipo($pack['tipo']) ?> text-xs font-semibold px-2 py-0.5"><?= TIPOS[$pack['tipo']] ?></span>
          <h1 class="font-bold tracking-tight text-sky-950 text-3xl sm:text-4xl dark:text-sky-100"><?= htmlspecialchars($pack['nome']) ?></h1>
          <p class="text-slate-600 dark:text-slate-300">
            <?= htmlspecialchars($pack['destino']) ?>, <?= htmlspecialchars($pack['pais']) ?> · <?= $pack['dias'] ?> dias ·
            <strong class="text-sky-800 dark:text-sky-300"><?= $pack['preco'] ?> €</strong> por pessoa
          </p>
        </div>

        <div class="grid gap-8 lg:grid-cols-3 items-start">
          <div class="lg:col-span-2 min-w-0 flex flex-col gap-8">
            <figure id="foto-pack">
              <?php $foto = caminhoFoto($pack, 'grande'); ?>
              <?php if ($foto !== ''): ?>
                <img
                  src="<?= htmlspecialchars($foto) ?>"
                  alt="<?= htmlspecialchars($pack['foto_alt']) ?>"
                />
              <?php else: ?>
                <!-- Ainda sem fotografia: um fundo cinzento com o tamanho da imagem -->
                <div class="sem-foto" aria-hidden="true"></div>
              <?php endif; ?>
              <?= botaoFavorito($pack, 'absolute top-3 right-3') ?>
            </figure>

            <section aria-labelledby="t-descricao" class="flex flex-col gap-3">
              <h2 id="t-descricao" class="font-bold tracking-tight text-sky-950 text-xl dark:text-sky-100">Sobre esta viagem</h2>
              <p class="leading-relaxed text-slate-700 dark:text-slate-300"><?= htmlspecialchars($pack['descricao']) ?></p>
            </section>

            <section aria-labelledby="t-roteiro" class="flex flex-col gap-3">
              <h2 id="t-roteiro" class="font-bold tracking-tight text-sky-950 text-xl dark:text-sky-100">Ideias para cada dia</h2>
              <?php if (count($roteiro) === 0): ?>
                <p class="text-slate-600 dark:text-slate-300">Ainda não há ideias para este pack. Fala connosco e preparamos um roteiro à tua medida.</p>
              <?php else: ?>
                <ol id="roteiro">
                  <?php foreach ($roteiro as $dia): ?>
                    <li>
                      <span class="dia">Dia <?= $dia['dia'] ?></span>
                      <p><?= htmlspecialchars($dia['texto']) ?></p>
                    </li>
                  <?php endforeach; ?>
                </ol>
              <?php endif; ?>
            </section>
          </div>

          <!-- Resumo: no computador fica fixo ao lado (lg:sticky) enquanto se lê o roteiro -->
          <aside aria-labelledby="t-resumo" class="rounded-lg border border-slate-200 bg-white p-5 flex flex-col gap-5 lg:sticky lg:top-4 dark:bg-slate-800 dark:border-slate-700">
            <h2 id="t-resumo" class="sr-only">Resumo do pack</h2>
            <p class="text-sky-800 font-bold text-3xl dark:text-sky-300">
              <?= $pack['preco'] ?> € <span class="text-sm font-normal text-slate-500 dark:text-slate-400">por pessoa</span>
            </p>

            <div class="flex flex-col gap-2">
              <h3 class="text-xs uppercase tracking-widest text-slate-500 dark:text-slate-400">O que inclui</h3>
              <ul id="inclui" class="flex flex-col gap-1">
                <?php foreach ($inclui as $item): ?>
                  <li><?= htmlspecialchars($item) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>

            <div class="flex flex-col gap-1">
              <h3 class="text-xs uppercase tracking-widest text-slate-500 dark:text-slate-400">Melhor época</h3>
              <p><?= htmlspecialchars($pack['melhor_epoca']) ?></p>
            </div>

            <!-- O tempo no destino: o js/tempo.js lê as coordenadas e preenche os dois parágrafos -->
            <div
              id="tempo"
              data-latitude="<?= $pack['latitude'] ?>"
              data-longitude="<?= $pack['longitude'] ?>"
            >
              <h3 class="text-xs uppercase tracking-widest text-slate-500 dark:text-slate-400">O tempo agora em <?= htmlspecialchars($cidadeTempo) ?></h3>
              <p id="tempo-temperatura" hidden></p>
              <p id="tempo-estado" role="status">A carregar...</p>
              <p class="text-xs text-slate-500 dark:text-slate-400">Dados: <a href="https://open-meteo.com/" class="hover:underline">Open-Meteo</a></p>
            </div>

            <a href="contactos.php?pack=<?= urlencode($pack['codigo']) ?>" class="rounded bg-orange-400 text-orange-950 font-semibold px-5 py-2.5 text-center hover:bg-orange-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-sky-600">Pedir informações</a>
            <a href="mala.php?tipo=<?= urlencode($pack['tipo']) ?>" class="text-sm text-center font-medium text-sky-700 hover:underline dark:text-sky-300">Prepara a mala para esta viagem</a>
          </aside>
        </div>
      <?php endif; ?>
    </main>

    <?php require __DIR__ . '/inc/footer.php'; ?>
  </body>
</html>
