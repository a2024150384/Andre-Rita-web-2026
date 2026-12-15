<?php
// Mala Pronta · inc/fotos.php · funções das fotografias
//
// Só constantes e funções: não escreve nada nem usa variáveis da página.
// Usado por bd/criar-fotos.php. É a função gravarVersoes() do admin/inc/fotos.php do professor,
// adaptada: em vez de receber um ficheiro enviado por formulário, recebe uma fotografia
// que já está em imagens/packs/, e os ficheiros novos têm o código do pack no nome.
//
//   gravarVersoes() → o trabalho do GD: versão grande + miniatura, em JPEG
//
// Ficheiros criados, para cada fotografia imagens/packs/<codigo>.jpg (que fica intacta):
//   imagens/packs/<codigo>-grande.jpg  cabe em 1200 × 1200, sem cortar  → página do pack
//   imagens/packs/<codigo>-mini.jpg    400 × 300 exatos, cortada ao centro → cartões

const PASTA_FOTOS    = __DIR__ . '/../imagens/packs'; // no disco
const GRANDE_MAX     = 1200;  // lado maior da versão grande
const MINI_LARGURA   = 400;
const MINI_ALTURA    = 300;
const QUALIDADE_JPEG = 82;    // 0 a 100: 82 quase não se distingue do original e pesa muito menos

// Abre a imagem com o GD e grava as duas versões em JPEG.
// $tipo é o tipo REAL da imagem, lido do conteúdo com getimagesize() (ex.: 'image/jpeg').
// Devolve true se correu bem.
function gravarVersoes(string $ficheiro, string $tipo, string $codigo): bool
{
    // --- 1. Abrir, conforme o tipo REAL ---
    $imagem = match ($tipo) {
        'image/jpeg' => imagecreatefromjpeg($ficheiro),
        'image/png'  => imagecreatefrompng($ficheiro),
        'image/webp' => imagecreatefromwebp($ficheiro),
        default      => false,
    };
    if ($imagem === false) {
        return false;
    }

    // --- 2. Endireitar fotografias de telemóvel (etiqueta EXIF) ---
    // O telemóvel grava a foto sempre "deitada" e escreve numa etiqueta como a deve rodar.
    if ($tipo === 'image/jpeg' && function_exists('exif_read_data')) {
        $exif = @exif_read_data($ficheiro); // @: algumas fotos não têm EXIF e isso não é um erro
        $imagem = match ($exif['Orientation'] ?? 1) {
            3       => imagerotate($imagem, 180, 0),
            6       => imagerotate($imagem, -90, 0),
            8       => imagerotate($imagem, 90, 0),
            default => $imagem,
        };
    }

    $largura = imagesx($imagem);
    $altura  = imagesy($imagem);
    $branco  = 0xFFFFFF; // o JPEG não tem transparência

    // --- 3. Versão grande: o MENOR fator (cabe), nunca aumenta (o 1) ---
    // Ex.: 5621 × 3747 → fator = min(1200/5621, 1200/3747, 1) = 0,213 → 1200 × 800
    $fator       = min(GRANDE_MAX / $largura, GRANDE_MAX / $altura, 1);
    $larguraNova = (int) round($largura * $fator);
    $alturaNova  = (int) round($altura * $fator);
    $grande = imagecreatetruecolor($larguraNova, $alturaNova);
    imagefill($grande, 0, 0, $branco);
    imagecopyresampled($grande, $imagem, 0, 0, 0, 0, $larguraNova, $alturaNova, $largura, $altura);

    // --- 4. Miniatura: o MAIOR fator (cobre os 400 × 300) e corta o que sobra, ao centro ---
    // Ex.: 5621 × 3747 → fator = max(400/5621, 300/3747) = 0,080
    //      usa-se um retângulo de 5000 × 3747 do centro da foto, que reduzido dá 400 × 300
    $fator        = max(MINI_LARGURA / $largura, MINI_ALTURA / $altura);
    $larguraUsada = (int) round(MINI_LARGURA / $fator);
    $alturaUsada  = (int) round(MINI_ALTURA / $fator);
    $x            = (int) (($largura - $larguraUsada) / 2);
    $y            = (int) (($altura - $alturaUsada) / 2);
    $mini = imagecreatetruecolor(MINI_LARGURA, MINI_ALTURA);
    imagefill($mini, 0, 0, $branco);
    imagecopyresampled($mini, $imagem, 0, 0, $x, $y, MINI_LARGURA, MINI_ALTURA, $larguraUsada, $alturaUsada);

    // --- 5. Gravar ---
    return imagejpeg($grande, PASTA_FOTOS . "/$codigo-grande.jpg", QUALIDADE_JPEG)
        && imagejpeg($mini, PASTA_FOTOS . "/$codigo-mini.jpg", QUALIDADE_JPEG);
}
