<?php
// Mala Pronta Admin · admin/inc/formatar.php
// Funções para mostrar datas e meses dos pedidos (index.php e pedido.php).
// Só funções: não escreve nada nem usa variáveis da página.
//
//   dataHora('2026-11-03 14:25:10')  → '03/11/2026 14:25'
//   mesViagem('2027-05')             → 'maio de 2027'   (null → '—')
//                                      (serve também para o filtro por mês do pedido, no index.php)

const MESES = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho',
               'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];

// A coluna criado_em vem no formato do SQLite: "ano-mês-dia hora:minuto:segundo"
function dataHora(string $data): string
{
    $d = DateTime::createFromFormat('Y-m-d H:i:s', $data);
    return $d ? $d->format('d/m/Y H:i') : $data;
}

// A coluna mes é opcional e vem como "2027-05" (o formato do <input type="month">)
function mesViagem(?string $mes): string
{
    if ($mes === null || !preg_match('/^([0-9]{4})-(0[1-9]|1[0-2])$/', $mes, $partes)) {
        return '—';
    }
    return MESES[(int) $partes[2] - 1] . ' de ' . $partes[1];
}
