<?php
// Mala Pronta Admin · admin/entrar.php
// Utilizador + password. Se estiverem certos, guarda o login na sessão e vai para a lista de pedidos.
// O utilizador e o hash da password estão em admin/config.php.

require __DIR__ . '/config.php';
require __DIR__ . '/inc/sessao.php';

// Já tem sessão iniciada? Vai diretamente para a lista
if (adminComSessao()) {
    header('Location: index.php');
    exit;
}

$utilizador = '';
$erro       = '';
$aviso      = isset($_GET['saiu']) ? 'Sessão terminada.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $utilizador = trim($_POST['utilizador'] ?? '');
    $password   = $_POST['password'] ?? ''; // a password não leva trim

    if ($utilizador === '' || $password === '') {
        $erro = 'Preenche o utilizador e a password.';
    } elseif ($utilizador !== ADMIN_UTILIZADOR || !password_verify($password, ADMIN_HASH)) {
        // Mensagem igual para os dois casos: não revela se o utilizador existe
        $erro = 'Utilizador ou password incorretos.';
    } else {
        // Id de sessão novo ao entrar: um id antigo (que alguém pudesse conhecer) deixa de servir
        session_regenerate_id(true);
        $_SESSION['admin'] = ADMIN_UTILIZADOR;
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex" />
    <title>Entrar · Mala Pronta Admin</title>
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
    <header id="menu-admin">
      <div class="mx-auto max-w-6xl w-full px-4 py-3 flex items-center gap-2">
        <img src="../imagens/logo.svg" alt="" class="w-8 h-8" />
        <span class="text-lg font-bold tracking-tight">Mala Pronta</span>
        <span class="text-xs uppercase tracking-widest text-slate-400">administração</span>
      </div>
    </header>

    <main class="flex-1 px-4 py-12 flex items-start justify-center">
      <div class="w-full max-w-sm flex flex-col gap-6">
        <div class="text-center">
          <h1 class="text-2xl font-bold tracking-tight">Administração</h1>
          <p class="text-slate-500 mt-1">Acesso reservado</p>
        </div>

        <?php if ($aviso !== ''): ?>
          <p class="aviso" role="status"><?= htmlspecialchars($aviso) ?></p>
        <?php endif; ?>

        <form action="entrar.php" method="post" class="caixa flex flex-col gap-4">
          <div class="flex flex-col gap-1">
            <label for="utilizador" class="text-sm font-medium">Utilizador</label>
            <input type="text" id="utilizador" name="utilizador" required autocomplete="username"
                   value="<?= htmlspecialchars($utilizador) ?>" class="campo" />
          </div>

          <div class="flex flex-col gap-1">
            <label for="password" class="text-sm font-medium">Password</label>
            <input type="password" id="password" name="password" required autocomplete="current-password"
                   class="campo" />
          </div>

          <?php if ($erro !== ''): ?>
            <p class="erro" role="alert"><?= htmlspecialchars($erro) ?></p>
          <?php endif; ?>

          <button type="submit" class="botao">Entrar</button>
        </form>

        <p class="text-center text-sm"><a href="../index.php" class="ligacao">← Voltar ao site</a></p>
      </div>
    </main>
  </body>
</html>
