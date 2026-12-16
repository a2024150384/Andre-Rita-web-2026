<?php
// Cria a versão grande e a miniatura de cada fotografia de imagens/packs/ (com o GD).
// Está em bd/ junto do criar-bd.php porque, como ele, é um script de preparação do site:
// corre-se uma vez (e outra vez sempre que se acrescenta ou troca uma fotografia).
//
// Duas formas de correr:
//   no terminal, na pasta do site:  php bd/criar-fotos.php
//   no browser, com o servidor PHP a correr:  http://localhost:8000/bd/criar-fotos.php
//
// Para cada imagens/packs/<codigo>.jpg cria <codigo>-grande.jpg e <codigo>-mini.jpg
// (as funções estão em inc/fotos.php). As fotografias originais não são alteradas.
// Se as versões já existirem, são substituídas.

require __DIR__ . '/../inc/fotos.php';

// As fotografias atuais já foram reduzidas (1600 píxeis no lado maior), mas uma fotografia nova pode ser enorme.
// Aberta pelo GD, cada píxel ocupa uns 4 bytes: uma de 8158 × 4589 (37 milhões) são ~150 MB de memória,
// mais do que os 128 MB que o PHP deixa usar por omissão. Só este script sobe o limite.
ini_set('memory_limit', '512M');

$linhas = [];
$erros  = 0;

if (!function_exists('imagecreatetruecolor')) {
    $linhas[] = 'O PHP não tem a extensão GD ativa. Liga-a no php.ini (extension=gd) e tenta outra vez.';
    $erros++;
} else {
    // glob() devolve a lista de ficheiros que correspondem ao padrão, por ordem alfabética
    foreach (glob(PASTA_FOTOS . '/*.jpg') as $ficheiro) {
        $codigo = basename($ficheiro, '.jpg'); // 'imagens/packs/roma.jpg' → 'roma'

        // Saltar as versões que este script criou numa vez anterior
        if (str_ends_with($codigo, '-grande') || str_ends_with($codigo, '-mini')) {
            continue;
        }

        $info = getimagesize($ficheiro); // tipo REAL e tamanho, lidos do conteúdo
        if ($info === false) {
            $linhas[] = "$codigo: não é uma imagem válida.";
            $erros++;
            continue;
        }

        if (gravarVersoes($ficheiro, $info['mime'], $codigo)) {
            $grande = getimagesize(PASTA_FOTOS . "/$codigo-grande.jpg");
            $linhas[] = "$codigo: original {$info[0]} × {$info[1]} → grande {$grande[0]} × {$grande[1]} e miniatura "
                      . MINI_LARGURA . ' × ' . MINI_ALTURA;
        } else {
            $linhas[] = "$codigo: não foi possível criar as versões.";
            $erros++;
        }
    }

    $linhas[] = $erros === 0 ? 'Fotografias prontas.' : "Terminado com $erros erro(s).";
}

if ($erros > 0) {
    http_response_code(500);
}

// No terminal mostra texto simples; no browser, uma página mínima
if (PHP_SAPI === 'cli') {
    echo implode(PHP_EOL, $linhas) . PHP_EOL;
} else {
    echo '<!DOCTYPE html><meta charset="utf-8"><title>Criar fotografias</title>';
    foreach ($linhas as $linha) {
        echo '<p>' . htmlspecialchars($linha) . '</p>';
    }
}
