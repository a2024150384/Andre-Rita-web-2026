<?php
// Mala Pronta Admin · admin/inc/so-admin.php
// Vai no topo de todas as páginas protegidas:
//   require __DIR__ . '/inc/so-admin.php';
// Se o login não estiver feito, manda para entrar.php e não corre mais nada.

require __DIR__ . '/sessao.php';

if (!adminComSessao()) {
    header('Location: entrar.php');
    exit;
}
