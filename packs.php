<?php
// Mala Pronta · packs.php · Lista de packs, com filtros
//
// De cima a baixo:
//   1. Ler os filtros do endereço ($_GET), enviados pelo formulário (method="get"):
//        packs.php?orcamento=600&dias=5&tipo=cidade
//      Cada filtro é opcional. Se vier vazio, não filtra.
//   2. Validar cada valor. Um valor inválido (ex.: orcamento=abc) acrescenta uma mensagem à lista
//      $erros e esse filtro é ignorado; os outros continuam a valer.
//      (Aqui é uma lista, e não um só $erro como no entrar.php, porque os filtros são independentes:
//      podem estar dois errados ao mesmo tempo e convém dizer os dois.)
//   3. Montar o WHERE só com os filtros válidos e fazer a consulta com prepare():
//      os valores vão como parâmetros com nome (:orcamento, :dias, :tipo), nunca colados no SQL.
//   4. Mostrar os cartões com foreach, ou uma mensagem quando não há resultados.
//      O HTML de cada cartão está em inc/cartao-pack.php (é o mesmo da página favoritos.php).
//
// Porquê GET e não POST? Filtrar só LÊ dados: o endereço fica com os filtros
// e pode ser guardado nos favoritos do browser ou enviado a alguém.

require __DIR__ . '/inc/funcoes.php';

$erroBd   = '';
$erros    = []; // uma mensagem por cada filtro inválido
$packs    = [];
$duracoes = []; // os números de dias que existem na base: [4, 5, 6, 7]

// O que veio no endereço, para validar e para voltar a mostrar no formulário
$orcamento = trim($_GET['orcamento'] ?? '');
$dias      = $_GET['dias'] ?? '';
$tipo      = $_GET['tipo'] ?? '';

$condicoes  = []; // pedaços do WHERE:  ['preco <= :orcamento', 'tipo = :tipo']
$parametros = []; // valores de cada parâmetro: ['orcamento' => 600, 'tipo' => 'cidade']

try {
    require __DIR__ . '/bd/ligacao.php';

    // As durações para o <select> vêm da base: se se acrescentar um pack de 10 dias, aparece sozinho.
    // FETCH_COLUMN: só a 1.ª coluna de cada linha, numa lista simples [4, 5, 6, 7]
    $duracoes = $bd->query('SELECT DISTINCT dias FROM packs ORDER BY dias')->fetchAll(PDO::FETCH_COLUMN);

    // --- Orçamento máximo por pessoa: número inteiro maior do que zero ---
    if ($orcamento !== '') {
        $valor = filter_var($orcamento, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($valor === false) {
            $erros[] = 'O orçamento tem de ser um número inteiro de euros, maior do que zero. Esse filtro foi ignorado.';
        } else {
            $condicoes[] = 'preco <= :orcamento';
            $parametros['orcamento'] = $valor;
        }
    }

    // --- Número de dias: tem de ser um dos que existem na lista ---
    if ($dias !== '') {
        $valor = filter_var($dias, FILTER_VALIDATE_INT);
        if ($valor === false || !in_array($valor, $duracoes)) {
            $erros[] = 'Escolhe o número de dias a partir da lista. Esse filtro foi ignorado.';
        } else {
            $condicoes[] = 'dias = :dias';
            $parametros['dias'] = $valor;
        }
    }

    // --- Tipo de viagem: tem de ser uma das chaves de TIPOS (praia, cidade, aventura, cultura) ---
    if ($tipo !== '') {
        if (!array_key_exists($tipo, TIPOS)) {
            $erros[] = 'Escolhe o tipo de viagem a partir da lista. Esse filtro foi ignorado.';
        } else {
            $condicoes[] = 'tipo = :tipo';
            $parametros['tipo'] = $tipo;
        }
    }

    // O SQL só tem WHERE se houver algum filtro válido.
    // implode junta os pedaços: 'preco <= :orcamento AND tipo = :tipo'
    $sql = 'SELECT codigo, nome, destino, pais, tipo, dias, preco, resumo, inclui, foto_alt FROM packs';
    if (count($condicoes) > 0) {
        $sql .= ' WHERE ' . implode(' AND ', $condicoes);
    }
    $sql .= ' ORDER BY preco, id';

    $consulta = $bd->prepare($sql);
    $consulta->execute($parametros);
    $packs = $consulta->fetchAll();
} catch (RuntimeException $e) { // apanha também PDOException (é subclasse)
    $erroBd = $e->getMessage();
}

$comFiltros = count($condicoes) > 0;
$total      = count($packs);
?>
<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Packs · Mala Pronta</title>
    <link rel="icon" href="imagens/logo.svg" type="image/svg+xml" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
    />
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="js/tema.js"></script>
    <link rel="stylesheet" href="css/packs.css" />
    <script src="js/menu.js" defer></script>
    <script src="js/modo-escuro.js" defer></script>
    <script src="js/favoritos.js" defer></script>
  </head>

  <body
    class="bg-slate-50 text-slate-900 font-['Poppins',sans-serif] antialiased min-h-screen flex flex-col dark:bg-slate-900 dark:text-slate-100"
  >
    <?php
    $paginaAtual = 'packs';
    require __DIR__ . '/inc/header.php';
    ?>

    <main class="flex-1 mx-auto max-w-6xl w-full px-4 py-8 flex flex-col gap-6">
      <div class="flex flex-col gap-1">
        <h1 class="font-bold tracking-tight text-sky-950 text-3xl sm:text-4xl dark:text-sky-100">Packs de viagem</h1>
        <p class="text-slate-600 dark:text-slate-300">
          Todos os packs incluem o voo de ida e volta e o alojamento. O preço é por pessoa.
        </p>
      </div>

      <!-- Filtros: method="get" põe os valores no endereço (packs.php?orcamento=600&dias=5&tipo=cidade) -->
      <form
        id="filtros"
        action="packs.php"
        method="get"
        class="rounded-lg border border-slate-200 bg-white p-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:items-end dark:bg-slate-800 dark:border-slate-700"
      >
        <div class="flex flex-col gap-1">
          <label for="orcamento" class="text-sm font-medium">Orçamento máximo por pessoa (€)</label>
          <input id="orcamento" name="orcamento" type="number" min="1" step="1" inputmode="numeric"
                 placeholder="ex.: 600" value="<?= htmlspecialchars($orcamento) ?>" class="campo" />
        </div>
        <div class="flex flex-col gap-1">
          <label for="dias" class="text-sm font-medium">Número de dias</label>
          <select id="dias" name="dias" class="campo">
            <option value="">Qualquer duração</option>
            <?php foreach ($duracoes as $duracao): ?>
              <option value="<?= $duracao ?>" <?= (string) $duracao === $dias ? 'selected' : '' ?>><?= $duracao ?> dias</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="flex flex-col gap-1">
          <label for="tipo" class="text-sm font-medium">Tipo de viagem</label>
          <select id="tipo" name="tipo" class="campo">
            <option value="">Todos os tipos</option>
            <?php foreach (TIPOS as $valor => $nomeTipo): ?>
              <option value="<?= $valor ?>" <?= $valor === $tipo ? 'selected' : '' ?>><?= $nomeTipo ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="flex flex-wrap items-center gap-3">
          <button type="submit" class="rounded bg-orange-400 text-orange-950 font-semibold px-5 py-2 hover:bg-orange-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-sky-600">Filtrar</button>
          <?php if ($comFiltros || count($erros) > 0): ?>
            <a href="packs.php" class="text-sm font-medium text-sky-700 hover:underline dark:text-sky-300">Limpar filtros</a>
          <?php endif; ?>
        </div>
      </form>

      <?php if (count($erros) > 0): ?>
        <div class="rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
          <ul class="flex flex-col gap-1">
            <?php foreach ($erros as $erro): ?>
              <li><?= htmlspecialchars($erro) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if ($erroBd !== ''): ?>
        <p class="rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
          <?= htmlspecialchars($erroBd) ?>
        </p>

      <?php elseif ($total === 0): ?>
        <!-- Sem resultados -->
        <div class="rounded-lg border border-dashed border-slate-300 bg-white px-6 py-10 text-center flex flex-col items-center gap-3 dark:bg-slate-800 dark:border-slate-600" role="status">
          <p class="font-semibold text-lg">Não encontrámos packs com esses filtros.</p>
          <p class="text-slate-600 dark:text-slate-300">Experimenta aumentar o orçamento, escolher outra duração ou outro tipo de viagem.</p>
          <a href="packs.php" class="rounded border border-sky-700 text-sky-800 font-semibold px-4 py-2 hover:bg-sky-50 dark:border-sky-300 dark:text-sky-200 dark:hover:bg-sky-950">Ver todos os packs</a>
        </div>

      <?php else: ?>
        <section aria-labelledby="t-lista" class="flex flex-col gap-4">
          <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 id="t-lista" class="font-semibold">
              <?= $total ?> <?= $total === 1 ? 'pack' : 'packs' ?>
              <?= $comFiltros ? ($total === 1 ? 'encontrado' : 'encontrados') : ($total === 1 ? 'disponível' : 'disponíveis') ?>
            </h2>
            <!-- Filtro dos favoritos: funciona só no browser (js/favoritos.js), sem voltar ao servidor -->
            <button
              type="button"
              id="so-favoritos"
              aria-pressed="false"
              class="rounded-full border border-slate-300 px-3 py-1.5 text-sm font-medium hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 aria-pressed:bg-red-50 aria-pressed:border-red-300 aria-pressed:text-red-700 dark:border-slate-600 dark:hover:bg-slate-700 dark:aria-pressed:bg-red-950 dark:aria-pressed:text-red-300"
            >
              <span aria-hidden="true">♥</span> Ver só os favoritos
            </button>
          </div>

          <p id="sem-favoritos" hidden class="rounded border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300" role="status">
            Ainda não tens favoritos nesta lista. Carrega no coração de um pack para o guardares.
          </p>

          <ul id="lista-packs" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($packs as $pack): ?>
              <?php require __DIR__ . '/inc/cartao-pack.php'; ?>
            <?php endforeach; ?>
          </ul>
        </section>
      <?php endif; ?>
    </main>

    <?php require __DIR__ . '/inc/footer.php'; ?>
  </body>
</html>
