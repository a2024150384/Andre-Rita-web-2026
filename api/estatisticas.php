<?php
// Mala Pronta · api/estatisticas.php · Estatísticas em JSON
//
// Não é uma página: devolve só dados, em JSON, para o js/estatisticas.js ir buscar com fetch().
// Para ver o resultado, abrir no browser:  http://localhost:8000/api/estatisticas.php
//
// Todos os números são calculados pela base de dados (COUNT, AVG, SUM e GROUP BY).
// São só totais: nenhum nome, email ou telemóvel dos pedidos sai daqui.
// Se algo falhar, devolve {"erro": "..."} com o código HTTP 500.

header('Content-Type: application/json; charset=utf-8');

try {
    require __DIR__ . '/../bd/ligacao.php';

    // Totais: cada subconsulta dá um número. COALESCE: sem pedidos, o SUM dá NULL e passa a 0.
    $totais = $bd->query('SELECT (SELECT COUNT(*) FROM packs)                    AS packs,
                                 (SELECT ROUND(AVG(preco)) FROM packs)           AS preco_medio,
                                 (SELECT COUNT(*) FROM pedidos)                  AS pedidos,
                                 (SELECT COALESCE(SUM(pessoas), 0) FROM pedidos) AS pessoas')->fetch();

    // Quantos packs há de cada tipo, e o preço médio
    $packsPorTipo = $bd->query('SELECT tipo, COUNT(*) AS total, ROUND(AVG(preco)) AS preco_medio
                                FROM packs
                                GROUP BY tipo
                                ORDER BY total DESC, tipo')->fetchAll();

    // LEFT JOIN (e não JOIN): os packs sem pedidos também aparecem, com 0.
    // COUNT(pedidos.id) e não COUNT(*): num pack sem pedidos, pedidos.id é NULL e não conta.
    $pedidosPorPack = $bd->query('SELECT packs.nome AS pack,
                                         COUNT(pedidos.id) AS total_pedidos,
                                         COALESCE(SUM(pedidos.pessoas), 0) AS total_pessoas
                                  FROM packs
                                  LEFT JOIN pedidos ON pedidos.pack_id = packs.id
                                  GROUP BY packs.id
                                  ORDER BY total_pedidos DESC, total_pessoas DESC, packs.nome')->fetchAll();

    // strftime('%Y-%m', …) tira o ano e o mês da data: "2026-11-04 08:46:00" → "2026-11"
    // GROUP BY com a expressão toda: "GROUP BY mes" agrupava pela coluna pedidos.mes, que é o mês da VIAGEM
    $pedidosPorMes = $bd->query("SELECT strftime('%Y-%m', criado_em) AS mes, COUNT(*) AS total
                                 FROM pedidos
                                 GROUP BY strftime('%Y-%m', criado_em)
                                 ORDER BY strftime('%Y-%m', criado_em)")->fetchAll();

    // Os 5 packs com mais pedidos. JOIN (e não LEFT JOIN): aqui só interessam packs com pedidos.
    // Com o mesmo número de pedidos, fica à frente o de maior valor estimado (preço × pessoas).
    $topPacks = $bd->query('SELECT packs.nome AS pack,
                                   COUNT(*) AS pedidos,
                                   SUM(pedidos.pessoas) AS pessoas,
                                   SUM(packs.preco * pedidos.pessoas) AS valor_estimado
                            FROM pedidos
                            JOIN packs ON packs.id = pedidos.pack_id
                            GROUP BY packs.id
                            ORDER BY pedidos DESC, valor_estimado DESC
                            LIMIT 5')->fetchAll();

    // Valor estimado de todos os pedidos, e o mesmo valor dividido por tipo de pack
    $valorTotal = $bd->query('SELECT COALESCE(SUM(packs.preco * pedidos.pessoas), 0)
                              FROM pedidos
                              JOIN packs ON packs.id = pedidos.pack_id')->fetchColumn();

    $valorPorTipo = $bd->query('SELECT packs.tipo,
                                       COALESCE(SUM(packs.preco * pedidos.pessoas), 0) AS valor
                                FROM packs
                                LEFT JOIN pedidos ON pedidos.pack_id = packs.id
                                GROUP BY packs.tipo
                                ORDER BY valor DESC')->fetchAll();

    // Oferta (packs) e procura (pedidos) de cada tipo.
    // DISTINCT: no JOIN, um pack com 4 pedidos aparece em 4 linhas, mas só conta uma vez.
    $procuraPorTipo = $bd->query('SELECT packs.tipo,
                                         COUNT(DISTINCT packs.id) AS packs,
                                         COUNT(pedidos.id) AS pedidos
                                  FROM packs
                                  LEFT JOIN pedidos ON pedidos.pack_id = packs.id
                                  GROUP BY packs.tipo
                                  ORDER BY pedidos DESC, packs.tipo')->fetchAll();

    // O mês em que as pessoas querem viajar (a coluna mes, que é opcional)
    $pedidosPorMesViagem = $bd->query('SELECT mes, COUNT(*) AS total
                                       FROM pedidos
                                       WHERE mes IS NOT NULL
                                       GROUP BY mes
                                       ORDER BY mes')->fetchAll();

    // Tamanho do grupo: a média (com uma casa decimal) e quantos pedidos há de cada tamanho
    $mediaPessoas = $bd->query('SELECT COALESCE(ROUND(AVG(pessoas), 1), 0) FROM pedidos')->fetchColumn();

    $distribuicao = $bd->query('SELECT pessoas, COUNT(*) AS total
                                FROM pedidos
                                GROUP BY pessoas
                                ORDER BY pessoas')->fetchAll();

    // Packs sem pedidos: depois do LEFT JOIN, são os que ficam com pedidos.id a NULL
    $packsSemPedidos = $bd->query('SELECT packs.nome
                                   FROM packs
                                   LEFT JOIN pedidos ON pedidos.pack_id = packs.id
                                   WHERE pedidos.id IS NULL
                                   ORDER BY packs.nome')->fetchAll(PDO::FETCH_COLUMN); // só os nomes

    $dados = [
        'totais'           => $totais,
        'packs_por_tipo'   => $packsPorTipo,
        'pedidos_por_pack' => $pedidosPorPack,
        'pedidos_por_mes'  => $pedidosPorMes,
        'top_packs'        => $topPacks,
        'valor_estimado'   => ['total' => $valorTotal, 'por_tipo' => $valorPorTipo],
        'procura_por_tipo' => $procuraPorTipo,
        'pedidos_por_mes_viagem' => $pedidosPorMesViagem,
        'grupo'            => ['media_pessoas' => $mediaPessoas, 'distribuicao' => $distribuicao],
        'packs_sem_pedidos' => $packsSemPedidos,
    ];
} catch (RuntimeException $e) { // apanha também PDOException (é subclasse)
    http_response_code(500);
    $dados = ['erro' => 'Não foi possível calcular as estatísticas.'];
}

// JSON_UNESCAPED_UNICODE: escreve "ã" em vez de "\u00e3"
echo json_encode($dados, JSON_UNESCAPED_UNICODE);
