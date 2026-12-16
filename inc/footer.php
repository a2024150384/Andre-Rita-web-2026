<?php
// Mala Pronta · inc/footer.php
// Rodapé igual em todas as páginas.
// Cada página faz, antes do </body>:  require __DIR__ . '/inc/footer.php';
?>
<footer class="border-t border-slate-200 bg-white dark:bg-slate-800 dark:border-slate-700">
  <div
    class="mx-auto max-w-6xl w-full px-4 py-6 text-xs text-slate-500 dark:text-slate-400 flex flex-wrap justify-between gap-2"
  >
    <p>Mala Pronta · Desenvolvimento para a Web · ISCAC 2026/2027</p>
    <p>André Alves e Rita Pereira · fotografias: Unsplash e Pexels</p>
    <p><a href="estatisticas.php" class="hover:underline hover:text-slate-700 dark:hover:text-slate-200">Estatísticas</a></p>
    <!-- Ligação discreta para a área de administração (pedidos de contactos) -->
    <p><a href="admin/entrar.php" class="hover:underline hover:text-slate-700 dark:hover:text-slate-200">Admin</a></p>
  </div>
</footer>
