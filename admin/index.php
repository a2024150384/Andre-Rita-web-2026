<?php
// Mala Pronta Admin · admin/index.php · Lista de pedidos
// O início do admin: abrir /admin/ mostra esta página.
// Protegida: sem sessão, o so-admin.php manda para entrar.php.
//
// Mostra os pedidos do formulário de contactos, os mais recentes primeiro,
// com o nome do pack (JOIN à tabela packs). Cada linha liga a pedido.php?id=N.
//
// Filtros por GET (ficam no endereço): index.php?pack=roma&mes=2026-11
//   pack → o código do pack · mes → o mês em que o pedido foi feito (criado_em)
// Só se aceitam valores que existam nas listas; qualquer outro é ignorado.

require __DIR__ . '/inc/so-admin.php';
require __DIR__ . '/inc/formatar.php';

$erroBd  = '';
$pedidos = [];
$packs   = []; // para o <select> dos packs
$meses   = []; // para o <select> dos meses: ['2026-12', '2026-11', …]

// Os filtros escolhidos ('' = todos)
$filtroPack = $_GET['pack'] ?? '';
$filtroMes  = $_GET['mes'] ?? '';

try {
    require __DIR__ . '/../bd/ligacao.php';

    // --- 1. As opções dos dois filtros ---
    $packs = $bd->query('SELECT codigo, nome FROM packs ORDER BY nome')->fetchAll();

    // strftime('%Y-%m', …) tira o ano e o mês da data; DISTINCT: cada mês aparece uma só vez
    $meses = $bd->query("SELECT DISTINCT strftime('%Y-%m', criado_em) AS mes_pedido
                         FROM pedidos
                         ORDER BY mes_pedido DESC")->fetchAll(PDO::FETCH_COLUMN); // só a 1.ª coluna

    // --- 2. Validar: um valor que não esteja nas listas é ignorado ---
    if (!in_array($filtroPack, array_column($packs, 'codigo'), true)) {
        $filtroPack = '';
    }
    if (!in_array($filtroMes, $meses, true)) {
        $filtroMes = '';
    }

    // --- 3. As condições do WHERE: uma por cada filtro escolhido ---
    // O texto SQL é sempre nosso; o que vem do endereço vai como parâmetro.
    $condicoes  = [];
    $parametros = [];
    if ($filtroPack !== '') {
        $condicoes[] = 'packs.codigo = :pack';
        $parametros['pack'] = $filtroPack;
    }
    if ($filtroMes !== '') {
        $condicoes[] = "strftime('%Y-%m', pedidos.criado_em) = :mes";
        $parametros['mes'] = $filtroMes;
    }
    $where = $condicoes ? 'WHERE ' . implode(' AND ', $condicoes) : '';

    // --- 4. Os pedidos ---
    $consulta = $bd->prepare("SELECT pedidos.id, pedidos.criado_em, pedidos.nome, pedidos.email,
                                     pedidos.pessoas, pedidos.mes, packs.nome AS pack
                              FROM pedidos
                              JOIN packs ON packs.id = pedidos.pack_id
                              $where
                              ORDER BY pedidos.criado_em DESC, pedidos.id DESC");
    $consulta->execute($parametros);
    $pedidos = $consulta->fetchAll();
} catch (RuntimeException $e) { // apanha também PDOException (é subclasse)
    $erroBd = 'Não foi possível ler os pedidos: ' . $e->getMessage();
}

$total     = count($pedidos); // conforme os filtros
$comFiltro = $filtroPack !== '' || $filtroMes !== '';

$paginaAtual = 'pedidos';
?>
<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex" />
    <title>Pedidos · Mala Pronta Admin</title>
    <link rel="icon" href="../imagens/logo.svg" type="image/svg+xml" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
    />
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <link rel="stylesheet" href="../css/admin.css" />
  </head>

  <body class="bg-slate-50 text-slate-900 font-['Poppins',sans-serif] antialiased min-h-screen flex flex-col">
    <?php require __DIR__ . '/inc/menu.php'; ?>

    <main class="flex-1 mx-auto max-w-6xl w-full px-4 py-8 flex flex-col gap-6">
      <div class="flex flex-wrap items-end justify-between gap-3">
        <h1 class="text-2xl font-bold tracking-tight">Pedidos de informações</h1>
        <!-- Contador: os pedidos que aparecem na lista, conforme os filtros -->
        <p class="contador">
          <strong><?= $total ?></strong> <?= $total === 1 ? 'pedido' : 'pedidos' ?>
        </p>
      </div>

      <?php if ($erroBd !== ''): ?>
        <p class="erro" role="alert"><?= htmlspecialchars($erroBd) ?></p>
      <?php else: ?>
        <!-- Filtros: method="get" põe as escolhas no endereço -->
        <form action="index.php" method="get" class="caixa flex flex-wrap items-end gap-4">
          <div class="flex flex-col gap-1 min-w-0">
            <label for="pack" class="text-sm font-medium">Pack</label>
            <select id="pack" name="pack" class="campo max-w-full">
              <option value="">Todos os packs</option>
              <?php foreach ($packs as $pack): ?>
                <option value="<?= htmlspecialchars($pack['codigo']) ?>" <?= $pack['codigo'] === $filtroPack ? 'selected' : '' ?>><?= htmlspecialchars($pack['nome']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="flex flex-col gap-1">
            <label for="mes" class="text-sm font-medium">Mês do pedido</label>
            <select id="mes" name="mes" class="campo">
              <option value="">Todos os meses</option>
              <?php foreach ($meses as $mes): ?>
                <option value="<?= htmlspecialchars($mes) ?>" <?= $mes === $filtroMes ? 'selected' : '' ?>><?= htmlspecialchars(mesViagem($mes)) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <button type="submit" class="botao">Filtrar</button>
          <!-- Limpar é só abrir a página sem nada no endereço -->
          <a href="index.php" class="botao botao-claro">Limpar filtros</a>
        </form>

        <?php if ($total === 0): ?>
          <p class="caixa text-slate-600"><?= $comFiltro ? 'Nenhum pedido com estes filtros.' : 'Ainda não há pedidos.' ?></p>
        <?php else: ?>
        <!-- No telemóvel a tabela não cabe: a caixa à volta faz scroll horizontal -->
        <div class="tabela-scroll" tabindex="0" role="region" aria-label="Lista de pedidos">
          <table class="tabela">
            <thead>
              <tr>
                <th scope="col">Data</th>
                <th scope="col">Nome</th>
                <th scope="col">Email</th>
                <th scope="col">Pack</th>
                <th scope="col" class="numero">Pessoas</th>
                <th scope="col">Mês</th>
                <th scope="col"><span class="sr-only">Ações</span></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($pedidos as $pedido): ?>
                <tr>
                  <td class="whitespace-nowrap"><?= htmlspecialchars(dataHora($pedido['criado_em'])) ?></td>
                  <td><?= htmlspecialchars($pedido['nome']) ?></td>
                  <td><?= htmlspecialchars($pedido['email']) ?></td>
                  <td><?= htmlspecialchars($pedido['pack']) ?></td>
                  <td class="numero"><?= (int) $pedido['pessoas'] ?></td>
                  <td class="whitespace-nowrap"><?= htmlspecialchars(mesViagem($pedido['mes'])) ?></td>
                  <td>
                    <a href="pedido.php?id=<?= (int) $pedido['id'] ?>" class="ligacao whitespace-nowrap"
                       >Ver<span class="sr-only"> o pedido de <?= htmlspecialchars($pedido['nome']) ?></span></a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php endif; ?>
      <?php endif; ?>
    </main>
  </body>
</html>
