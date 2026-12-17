<?php
// Mala Pronta Admin · admin/config.php
// Dados do único administrador. Não há tabela: são constantes.
//
// A password NUNCA fica em texto. Guarda-se só o hash, gerado uma vez no terminal:
//   php -r "echo password_hash('a-password', PASSWORD_DEFAULT);"
// e verificado no login com password_verify() (admin/entrar.php).
// Para mudar a password: gerar um hash novo e substituir o de baixo.

const ADMIN_UTILIZADOR = 'admin';
const ADMIN_HASH       = '$2y$10$F1UsWLs.uzH0.l.vdqdyl.rtWTX1AejYc.AfRWJGQctDMZlF6Hg62';
