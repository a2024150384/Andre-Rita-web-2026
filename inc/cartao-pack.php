<?php
// Mala Pronta · inc/cartao-pack.php
// O cartão de UM pack, igual na página Packs (packs.php) e na página Os meus favoritos (favoritos.php).
// Estava escrito dentro do foreach do packs.php; passou para aqui para não haver duas cópias.
//
// Usa a variável $pack (uma linha da tabela packs), que vem do foreach da página:
//   foreach ($packs as $pack) {
//       require __DIR__ . '/inc/cartao-pack.php';   // require (e não require_once): repete-se a cada volta
//   }
// Precisa do inc/funcoes.php (TIPOS, classesTipo, botaoFavorito e caminhoFoto).
// O aspeto do cartão está em css/packs.css (#lista-packs .card).

$foto = caminhoFoto($pack, 'mini');
$linkPack = 'pack.php?id=' . urlencode($pack['codigo']);
?>
<li>
  <article class="card">
    <!-- A fotografia também é um link para a página do pack.
         tabindex="-1" e aria-hidden: quem usa o teclado ou um leitor de ecrã
         já tem o link do título, assim não ouve o mesmo link duas vezes. -->
    <a href="<?= htmlspecialchars($linkPack) ?>" class="foto" tabindex="-1" aria-hidden="true">
      <?php if ($foto !== ''): ?>
        <img
          src="<?= htmlspecialchars($foto) ?>"
          alt="<?= htmlspecialchars($pack['foto_alt']) ?>"
          width="400"
          height="300"
          loading="lazy"
        />
      <?php else: ?>
        <!-- Ainda sem fotografia: um fundo cinzento com o tamanho da imagem -->
        <div class="sem-foto"></div>
      <?php endif; ?>
    </a>
    <?= botaoFavorito($pack, 'absolute top-2 right-2') ?>
    <div class="p-4 flex flex-col gap-2 flex-1">
      <span
        class="self-start rounded-full <?= classesTipo($pack['tipo']) ?> text-xs font-semibold px-2 py-0.5"
        ><?= TIPOS[$pack['tipo']] ?></span
      >
      <h3 class="font-semibold leading-tight">
        <a href="<?= htmlspecialchars($linkPack) ?>" class="titulo hover:underline"><?= htmlspecialchars($pack['nome']) ?></a>
      </h3>
      <p class="text-sm text-slate-500 dark:text-slate-400"><?= htmlspecialchars($pack['destino']) ?>, <?= htmlspecialchars($pack['pais']) ?> · <?= $pack['dias'] ?> dias</p>
      <p class="text-sm text-slate-700 dark:text-slate-300"><?= htmlspecialchars($pack['resumo']) ?></p>
      <p class="text-xs text-slate-500 dark:text-slate-400"><span class="font-semibold">Inclui:</span> <?= htmlspecialchars($pack['inclui']) ?></p>
      <p class="mt-auto pt-2 text-sky-800 font-bold dark:text-sky-300">
        <?= $pack['preco'] ?> € <span class="text-xs font-normal text-slate-500 dark:text-slate-400">por pessoa</span>
      </p>
      <a
        href="contactos.php?pack=<?= urlencode($pack['codigo']) ?>"
        class="btn"
        >Pedir informações</a
      >
    </div>
  </article>
</li>
