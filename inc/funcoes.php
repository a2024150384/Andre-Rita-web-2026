<?php
// Mala Pronta · inc/funcoes.php
// Constantes e funções usadas em várias páginas (index, packs, pack, quiz).
// Só constantes e funções: não escreve nada nem usa variáveis da página.
//
//   TIPOS            → os 4 tipos de viagem: o valor guardado na base e o nome que se mostra
//   classesTipo()    → as cores da etiqueta de cada tipo (Praia, Cidade, …)
//   botaoFavorito()  → o botão do coração de um pack (o comportamento está em js/favoritos.js)
//   caminhoFoto()    → o caminho da fotografia de um pack, ou '' se ainda não existir

// As chaves são os valores permitidos pelo CHECK da coluna packs.tipo
const TIPOS = [
    'praia'    => 'Praia',
    'cidade'   => 'Cidade',
    'aventura' => 'Aventura',
    'cultura'  => 'Cultura',
];

// Classes do Tailwind da etiqueta de cada tipo (as mesmas cores que já estavam nos cartões)
function classesTipo(string $tipo): string
{
    return match ($tipo) {
        'praia'    => 'bg-sky-100 text-sky-800 dark:bg-sky-900 dark:text-sky-200',
        'cidade'   => 'bg-violet-100 text-violet-800 dark:bg-violet-900 dark:text-violet-200',
        'aventura' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900 dark:text-emerald-200',
        'cultura'  => 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200',
        default    => 'bg-slate-100 text-slate-800',
    };
}

// Botão do coração. Começa sempre "desligado" (aria-pressed="false"):
// é o js/favoritos.js que, ao abrir a página, liga os que estão guardados no localStorage.
// $classes permite pô-lo por cima da fotografia (absolute) nos cartões.
function botaoFavorito(array $pack, string $classes = ''): string
{
    $codigo = htmlspecialchars($pack['codigo']);
    $nome   = htmlspecialchars($pack['nome']);

    return '<button type="button" data-favorito="' . $codigo . '" aria-pressed="false"'
         . ' aria-label="Guardar ' . $nome . ' nos favoritos" title="Favorito"'
         . ' class="' . $classes . ' z-10 w-10 h-10 rounded-full bg-white/90 text-xl leading-none text-slate-400 shadow grid place-items-center'
         . ' hover:text-red-500 aria-pressed:text-red-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-600'
         . ' dark:bg-slate-900/80 dark:text-slate-500 dark:aria-pressed:text-red-500">'
         . '<span aria-hidden="true">♥</span></button>';
}

// Caminho da fotografia de um pack, na versão 'mini' (cartões) ou 'grande' (página do pack):
//   caminhoFoto($pack, 'mini')  → 'imagens/packs/roma-mini.jpg'
// Se o ficheiro ainda não existir (pack novo sem fotografia, ou sem ter corrido bd/criar-fotos.php),
// devolve '' e a página mostra um fundo cinzento em vez de uma imagem partida.
function caminhoFoto(array $pack, string $versao): string
{
    $caminho = 'imagens/packs/' . $pack['codigo'] . '-' . $versao . '.jpg'; // para o browser
    // file_exists precisa do caminho no disco: a partir desta pasta (inc/), sobe um nível
    return file_exists(__DIR__ . '/../' . $caminho) ? $caminho : '';
}
