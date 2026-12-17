<?php
// Mala Pronta Admin · admin/inc/sessao.php
// Inicia a sessão do admin, separada da sessão do site público (a do contactos.php),
// e define uma função para saber se o administrador já entrou.
//
// - Nome próprio: o cookie chama-se "malapronta_admin" e não "PHPSESSID".
// - Caminho limitado à pasta admin/: o browser só envia o cookie para as páginas do admin.
//   (Todas as páginas do admin estão na mesma pasta, por isso basta a pasta da página aberta.)
// - httponly: o JavaScript da página não consegue ler o cookie.

$pastaAdmin = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/'; // ex.: "/admin/"

session_name('malapronta_admin');
session_set_cookie_params([
    'path'     => $pastaAdmin,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// true se o login já foi feito nesta sessão
function adminComSessao(): bool
{
    return !empty($_SESSION['admin']);
}
