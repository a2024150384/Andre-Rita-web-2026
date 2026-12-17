<?php
// Mala Pronta Admin · admin/inc/menu.php
// Barra de cima, igual em todas as páginas protegidas do admin.
//
// Antes do require, cada página diz quem é:
//   $paginaAtual = 'pedidos';
//   require __DIR__ . '/inc/menu.php';
// e o menu destaca essa opção (classe diferente + aria-current="page").
//   'pedidos' → Pedidos (index.php e pedido.php)
//
// O aspeto está em css/admin.css (#menu-admin).

$paginaAtual = $paginaAtual ?? '';
?>
<header id="menu-admin">
  <div class="mx-auto max-w-6xl w-full px-4 py-3 flex flex-wrap items-center justify-between gap-3">
    <a href="index.php" class="flex items-center gap-2">
      <img src="../imagens/logo.svg" alt="" class="w-8 h-8" />
      <span class="text-lg font-bold tracking-tight">Mala Pronta</span>
      <span class="text-xs uppercase tracking-widest text-slate-400">administração</span>
    </a>

    <nav aria-label="Administração">
      <ul class="flex flex-wrap items-center gap-1 text-sm">
        <li>
          <a href="index.php"
             class="opcao <?= $paginaAtual === 'pedidos' ? 'ativa' : '' ?>"
             <?= $paginaAtual === 'pedidos' ? 'aria-current="page"' : '' ?>>Pedidos</a>
        </li>
        <li><a href="../estatisticas.php" class="opcao">Estatísticas</a></li>
        <li><a href="../index.php" class="opcao">Ver o site</a></li>
        <li>
          <!-- Terminar sessão é uma alteração: vai por POST, não por link -->
          <form action="sair.php" method="post">
            <button type="submit" class="opcao">Sair</button>
          </form>
        </li>
      </ul>
    </nav>
  </div>
</header>
