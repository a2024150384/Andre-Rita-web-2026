<?php
// Mala Pronta Admin · admin/pedido.php · Detalhe de um pedido
// pedido.php?id=3 mostra todos os campos do pedido 3.
// Protegida: sem sessão, o so-admin.php manda para entrar.php.
//
// O id vem do endereço: valida-se como número inteiro positivo antes de ir à base,
// e vai para a consulta como parâmetro (:id), nunca colado no SQL.

require __DIR__ . '/inc/so-admin.php';
require __DIR__ . '/inc/formatar.php';

$erro   = '';
$pedido = false;

// false se não for um inteiro >= 1 (ex.: "abc", "-2", "3.5")
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id === false) {
    $erro = 'Pedido inválido.';
} else {
    try {
        require __DIR__ . '/../bd/ligacao.php';
        $consulta = $bd->prepare('SELECT pedidos.*, packs.nome AS pack, packs.codigo AS pack_codigo
                                  FROM pedidos
                                  JOIN packs ON packs.id = pedidos.pack_id
                                  WHERE pedidos.id = :id');
        $consulta->execute(['id' => $id]);
        $pedido = $consulta->fetch(); // false se não existir

        if ($pedido === false) {
            $erro = 'Não existe nenhum pedido com o número ' . $id . '.';
        }
    } catch (RuntimeException $e) { // apanha também PDOException (é subclasse)
        $erro = 'Não foi possível ler o pedido: ' . $e->getMessage();
    }
}

// Página não encontrada: o browser (e quem testa) fica a saber pelo código HTTP
if ($erro !== '') {
    http_response_code(404);
}

$paginaAtual = 'pedidos';
?>
<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex" />
    <title><?= $pedido ? 'Pedido n.º ' . (int) $pedido['id'] : 'Pedido' ?> · Mala Pronta Admin</title>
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

    <main class="flex-1 mx-auto max-w-3xl w-full px-4 py-8 flex flex-col gap-6">
      <p class="text-sm"><a href="index.php" class="ligacao">← Voltar à lista de pedidos</a></p>

      <?php if ($erro !== ''): ?>
        <p class="erro" role="alert"><?= htmlspecialchars($erro) ?></p>
      <?php else: ?>
        <h1 class="text-2xl font-bold tracking-tight">Pedido n.º <?= (int) $pedido['id'] ?></h1>

        <!-- Lista de pares "campo: valor" (dl/dt/dd) -->
        <dl id="detalhe-pedido" class="caixa">
          <div>
            <dt>Data do pedido</dt>
            <dd><?= htmlspecialchars(dataHora($pedido['criado_em'])) ?></dd>
          </div>
          <div>
            <dt>Nome</dt>
            <dd><?= htmlspecialchars($pedido['nome']) ?></dd>
          </div>
          <div>
            <dt>Email</dt>
            <dd><a href="mailto:<?= htmlspecialchars($pedido['email']) ?>" class="ligacao"><?= htmlspecialchars($pedido['email']) ?></a></dd>
          </div>
          <div>
            <dt>Telemóvel</dt>
            <dd><?= $pedido['telemovel'] !== null ? htmlspecialchars($pedido['telemovel']) : '—' ?></dd>
          </div>
          <div>
            <dt>Pack</dt>
            <dd>
              <a href="../pack.php?id=<?= urlencode($pedido['pack_codigo']) ?>" class="ligacao"
                 ><?= htmlspecialchars($pedido['pack']) ?></a>
            </dd>
          </div>
          <div>
            <dt>Pessoas</dt>
            <dd><?= (int) $pedido['pessoas'] ?></dd>
          </div>
          <div>
            <dt>Mês da viagem</dt>
            <dd><?= htmlspecialchars(mesViagem($pedido['mes'])) ?></dd>
          </div>
          <div>
            <dt>Mensagem</dt>
            <!-- nl2br depois do htmlspecialchars: mantém as mudanças de linha sem deixar passar HTML -->
            <dd><?= $pedido['mensagem'] !== null ? nl2br(htmlspecialchars($pedido['mensagem'])) : '—' ?></dd>
          </div>
        </dl>
      <?php endif; ?>
    </main>
  </body>
</html>
