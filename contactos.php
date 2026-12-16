<?php
// Mala Pronta · contactos.php · Pedido de informações sobre um pack
//
// O formulário envia por POST para esta mesma página. De cima a baixo:
//   1. Ler os packs da base (para o <select> e para o resumo com o preço).
//   2. Se veio um POST: validar no servidor, campo a campo (como o admin/entrar.php do professor).
//        - Com erro: mostra a mensagem numa caixa role="alert" e os campos mantêm o que foi escrito.
//        - Sem erros: INSERT na tabela pedidos, mensagem de sucesso na sessão e PRG
//          (Post/Redirect/Get): redirecionar para contactos.php em GET. Assim, carregar em F5
//          não volta a enviar o pedido, e a mensagem aparece uma só vez.
//   3. Mostrar a página (GET).
//
// No browser, o js/contactos.js valida cada campo e mostra o erro por baixo dele. Usa as regras do HTML
// (required, pattern, min, max…); o novalidate do <form> só desliga os balões de erro do próprio browser.
// Isso ajuda quem preenche, mas não chega, porque pode ser contornado. Por isso o PHP valida tudo outra vez.
//
// contactos.php?pack=roma abre o formulário com esse pack já escolhido (vem da página do pack).
// Cada campo validado tem um <p id="erro-..."> vazio, ligado ao campo por aria-describedby.
// O resumo ao lado (preço por pessoa × número de pessoas) é atualizado pelo js/contactos.js.

session_start(); // para guardar a mensagem de sucesso entre o POST e o GET

$erroBd = '';
$erro   = '';
$packs  = [];

// Valores do formulário: vazios no início, ou o que foi escrito (para não se perder com um erro)
$nome          = '';
$email         = '';
$telemovel     = '';
$packEscolhido = $_GET['pack'] ?? ''; // o pack que vem do endereço (contactos.php?pack=roma)
$pessoas       = '2';
$mes           = '';
$mensagem      = '';

try {
    require __DIR__ . '/bd/ligacao.php';
    $packs = $bd->query('SELECT id, codigo, nome, destino, pais, dias, preco
                         FROM packs
                         ORDER BY preco, id')->fetchAll();
} catch (RuntimeException $e) { // apanha também PDOException (é subclasse)
    $erroBd = $e->getMessage();
}

// Os mesmos packs, mas com o código como chave: ['roma' => [...], 'paris' => [...]]
// Serve para saber num instante se um código existe e qual é o id e o preço desse pack.
$packsPorCodigo = array_column($packs, null, 'codigo');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $erroBd === '') {
    $nome          = trim($_POST['nome'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $telemovel     = trim($_POST['telemovel'] ?? '');
    $packEscolhido = $_POST['pack'] ?? '';
    $pessoas       = trim($_POST['pessoas'] ?? '');
    $mes           = trim($_POST['mes'] ?? '');
    $mensagem      = trim($_POST['mensagem'] ?? '');

    // Número inteiro entre 1 e 10 (o mesmo que min="1" max="10" no HTML); false se não for
    $numPessoas = filter_var($pessoas, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 10]]);

    // Uma verificação de cada vez: mostra-se o primeiro erro encontrado
    if ($nome === '' || $email === '' || $packEscolhido === '' || $pessoas === '') {
        $erro = 'Preenche o nome, o email, o pack e o número de pessoas.';
    } elseif (mb_strlen($nome) < 3 || mb_strlen($nome) > 100) {
        // mb_strlen conta letras (o "ã" conta como uma); strlen contaria bytes
        $erro = 'O nome tem de ter entre 3 e 100 caracteres.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Indica um email válido.';
    } elseif ($telemovel !== '' && !preg_match('/^9[0-9]{8}$/', $telemovel)) {
        // a mesma regra do pattern="9[0-9]{8}" do HTML: 9 algarismos, a começar por 9
        $erro = 'O telemóvel tem de ter 9 algarismos e começar por 9 (ex.: 912345678).';
    } elseif (!isset($packsPorCodigo[$packEscolhido])) {
        $erro = 'Escolhe um pack da lista.';
    } elseif ($numPessoas === false) {
        $erro = 'O número de pessoas tem de ser entre 1 e 10.';
    } elseif ($mes !== '' && !preg_match('/^[0-9]{4}-(0[1-9]|1[0-2])$/', $mes)) {
        $erro = 'Indica o mês da viagem no formato ano-mês (ex.: 2027-05).';
    } elseif ($mes !== '' && $mes < date('Y-m')) {
        // "2027-05" < "2027-06": no formato ano-mês, comparar o texto é o mesmo que comparar as datas
        $erro = 'O mês da viagem não pode já ter passado.';
    } elseif (mb_strlen($mensagem) > 500) {
        $erro = 'A mensagem pode ter no máximo 500 caracteres.';
    } else {
        // Tudo certo: guardar o pedido.
        // Os campos opcionais vazios ficam NULL na base (e não texto vazio).
        $pack = $packsPorCodigo[$packEscolhido];
        try {
            $consulta = $bd->prepare('INSERT INTO pedidos (pack_id, nome, email, telemovel, pessoas, mes, mensagem)
                                      VALUES (:pack_id, :nome, :email, :telemovel, :pessoas, :mes, :mensagem)');
            $consulta->execute([
                'pack_id'   => $pack['id'],
                'nome'      => $nome,
                'email'     => $email,
                'telemovel' => $telemovel === '' ? null : $telemovel,
                'pessoas'   => $numPessoas,
                'mes'       => $mes === '' ? null : $mes,
                'mensagem'  => $mensagem === '' ? null : $mensagem,
            ]);

            // PRG: a mensagem fica na sessão e o browser é mandado fazer um GET a esta página
            $_SESSION['flash'] = 'Obrigado, ' . $nome . '! Recebemos o teu pedido para "' . $pack['nome']
                               . '" (' . $numPessoas . ($numPessoas === 1 ? ' pessoa' : ' pessoas')
                               . '). Respondemos em 24 horas úteis.';
            header('Location: contactos.php');
            exit;
        } catch (PDOException $e) {
            $erro = 'Não foi possível guardar o pedido. Tenta outra vez daqui a pouco.';
        }
    }
}

// Mensagem de sucesso deixada pelo POST: mostra-se uma vez e apaga-se
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

// Para o resumo: o pack escolhido (ou null) e o número de pessoas, se for válido
$packResumo    = $packsPorCodigo[$packEscolhido] ?? null;
$pessoasResumo = filter_var($pessoas, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 10]]);
?>
<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contactos · Mala Pronta</title>
    <link rel="icon" href="imagens/logo.svg" type="image/svg+xml" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
    />
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="js/tema.js"></script>
    <link rel="stylesheet" href="css/contactos.css" />
    <script src="js/menu.js" defer></script>
    <script src="js/modo-escuro.js" defer></script>
    <script src="js/favoritos.js" defer></script>
    <script src="js/contactos.js" defer></script>
  </head>

  <body
    class="bg-slate-50 text-slate-900 font-['Poppins',sans-serif] antialiased min-h-screen flex flex-col dark:bg-slate-900 dark:text-slate-100"
  >
    <?php
    $paginaAtual = 'contactos';
    require __DIR__ . '/inc/header.php';
    ?>

    <main class="flex-1 mx-auto max-w-6xl w-full px-4 py-8 flex flex-col gap-6">
      <div class="flex flex-col gap-1">
        <h1 class="font-bold tracking-tight text-sky-950 text-3xl sm:text-4xl dark:text-sky-100">Contactos</h1>
        <p class="text-slate-600 dark:text-slate-300">
          Escolhe o pack e diz-nos quantas pessoas são. Respondemos em 24 horas úteis.
        </p>
      </div>

      <?php if ($flash !== ''): ?>
        <p class="rounded border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800" role="status">
          <?= htmlspecialchars($flash) ?>
        </p>
      <?php endif; ?>

      <?php if ($erroBd !== ''): ?>
        <p class="rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
          <?= htmlspecialchars($erroBd) ?>
        </p>
      <?php endif; ?>

      <div class="grid gap-6 lg:grid-cols-3 items-start">
        <form
          id="formulario"
          action="contactos.php"
          method="post"
          novalidate
          class="lg:col-span-2 min-w-0 rounded-lg border border-slate-200 bg-white p-5 flex flex-col gap-6 dark:bg-slate-800 dark:border-slate-700"
        >
          <?php if ($erro !== ''): ?>
            <p class="rounded border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-800" role="alert">
              <?= htmlspecialchars($erro) ?>
            </p>
          <?php endif; ?>

          <fieldset class="flex flex-col gap-4">
            <legend class="font-bold tracking-tight text-sky-950 text-lg mb-2 dark:text-sky-100">Os teus dados</legend>
            <div class="flex flex-col gap-1">
              <label for="nome" class="text-sm font-medium"
                >Nome <span class="text-red-700 dark:text-red-400">*</span></label
              >
              <input id="nome" name="nome" type="text" autocomplete="name" required minlength="3" maxlength="100"
                     value="<?= htmlspecialchars($nome) ?>" aria-describedby="erro-nome" class="campo" />
              <p id="erro-nome" class="mensagem-erro" hidden></p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
              <div class="flex flex-col gap-1">
                <label for="email" class="text-sm font-medium"
                  >Email <span class="text-red-700 dark:text-red-400">*</span></label
                >
                <input id="email" name="email" type="email" autocomplete="email" required
                       value="<?= htmlspecialchars($email) ?>" aria-describedby="erro-email" class="campo" />
                <p id="erro-email" class="mensagem-erro" hidden></p>
              </div>
              <div class="flex flex-col gap-1">
                <label for="telemovel" class="text-sm font-medium"
                  >Telemóvel <span class="text-slate-500 font-normal dark:text-slate-400">(opcional)</span></label
                >
                <input id="telemovel" name="telemovel" type="tel" autocomplete="tel" pattern="9[0-9]{8}" placeholder="ex.: 912345678"
                       value="<?= htmlspecialchars($telemovel) ?>" aria-describedby="erro-telemovel" class="campo" />
                <p id="erro-telemovel" class="mensagem-erro" hidden></p>
              </div>
            </div>
          </fieldset>

          <fieldset class="flex flex-col gap-4">
            <legend class="font-bold tracking-tight text-sky-950 text-lg mb-2 dark:text-sky-100">A viagem</legend>
            <div class="flex flex-col gap-1">
              <label for="pack" class="text-sm font-medium"
                >Pack <span class="text-red-700 dark:text-red-400">*</span></label
              >
              <!-- Cada <option> leva o preço e os dados do pack em atributos data-*,
                   para o js/contactos.js atualizar o resumo sem voltar ao servidor -->
              <select id="pack" name="pack" required aria-describedby="erro-pack" class="campo">
                <option value="">Escolhe um pack</option>
                <?php foreach ($packs as $pack): ?>
                  <option
                    value="<?= htmlspecialchars($pack['codigo']) ?>"
                    data-preco="<?= $pack['preco'] ?>"
                    data-detalhes="<?= htmlspecialchars($pack['destino'] . ', ' . $pack['pais'] . ' · ' . $pack['dias'] . ' dias') ?>"
                    <?= $pack['codigo'] === $packEscolhido ? 'selected' : '' ?>
                  ><?= htmlspecialchars($pack['nome']) ?></option>
                <?php endforeach; ?>
              </select>
              <p id="erro-pack" class="mensagem-erro" hidden></p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
              <div class="flex flex-col gap-1">
                <label for="pessoas" class="text-sm font-medium"
                  >Número de pessoas <span class="text-red-700 dark:text-red-400">*</span></label
                >
                <input id="pessoas" name="pessoas" type="number" min="1" max="10" required
                       value="<?= htmlspecialchars($pessoas) ?>" aria-describedby="erro-pessoas" class="campo" />
                <p id="erro-pessoas" class="mensagem-erro" hidden></p>
              </div>
              <div class="flex flex-col gap-1">
                <label for="mes" class="text-sm font-medium"
                  >Quando queres ir? <span class="text-slate-500 font-normal dark:text-slate-400">(opcional)</span></label
                >
                <!-- O placeholder e o pattern só se veem nos browsers sem calendário de mês (ex.: Firefox) -->
                <input id="mes" name="mes" type="month" min="<?= date('Y-m') ?>" placeholder="aaaa-mm" pattern="[0-9]{4}-[0-9]{2}"
                       value="<?= htmlspecialchars($mes) ?>" aria-describedby="erro-mes" class="campo" />
                <p id="erro-mes" class="mensagem-erro" hidden></p>
              </div>
            </div>
            <div class="flex flex-col gap-1">
              <label for="mensagem" class="text-sm font-medium"
                >Mensagem <span class="text-slate-500 font-normal dark:text-slate-400">(opcional)</span></label
              >
              <textarea id="mensagem" name="mensagem" rows="4" maxlength="500" placeholder="ex.: Viajamos com uma criança de 5 anos." class="campo"><?= htmlspecialchars($mensagem) ?></textarea>
            </div>
          </fieldset>

          <div class="flex flex-wrap items-center gap-3 pt-2 border-t border-slate-200 dark:border-slate-700">
            <button type="submit" class="rounded bg-orange-400 text-orange-950 font-semibold px-5 py-2.5 hover:bg-orange-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-sky-600">Enviar pedido</button>
            <p class="text-xs text-slate-500 sm:ml-auto dark:text-slate-400">
              <span class="text-red-700 dark:text-red-400">*</span> campo obrigatório
            </p>
          </div>
        </form>

        <div class="flex flex-col gap-6">
          <!-- Resumo do pedido: o PHP escreve o estado inicial e o js/contactos.js atualiza-o -->
          <section id="resumo" aria-labelledby="t-resumo" class="flex flex-col gap-3">
            <h2 id="t-resumo" class="font-bold tracking-tight text-sky-950 text-lg dark:text-sky-100">O teu pedido</h2>

            <p id="resumo-vazio" class="text-sm text-slate-600 dark:text-slate-300" <?= $packResumo ? 'hidden' : '' ?>>
              Escolhe um pack para veres o preço total estimado.
            </p>

            <div id="resumo-pack" class="flex flex-col gap-3" <?= $packResumo ? '' : 'hidden' ?>>
              <div>
                <p id="resumo-nome" class="font-semibold"><?= $packResumo ? htmlspecialchars($packResumo['nome']) : '' ?></p>
                <p id="resumo-detalhes" class="text-sm text-slate-500 dark:text-slate-400">
                  <?= $packResumo ? htmlspecialchars($packResumo['destino'] . ', ' . $packResumo['pais'] . ' · ' . $packResumo['dias'] . ' dias') : '' ?>
                </p>
              </div>
              <dl class="grid grid-cols-2 gap-y-1 text-sm">
                <dt class="text-slate-500 dark:text-slate-400">Preço por pessoa</dt>
                <dd id="resumo-preco" class="text-right"><?= $packResumo ? $packResumo['preco'] . ' €' : '' ?></dd>
                <dt class="text-slate-500 dark:text-slate-400">Pessoas</dt>
                <dd id="resumo-pessoas" class="text-right"><?= $pessoasResumo !== false ? $pessoasResumo : '—' ?></dd>
                <dt class="pt-2 mt-1 border-t border-slate-200 font-semibold dark:border-slate-700">Total estimado</dt>
                <!-- aria-live: o leitor de ecrã anuncia o novo total quando muda -->
                <dd id="resumo-total" aria-live="polite" class="pt-2 mt-1 border-t border-slate-200 text-right text-xl font-bold text-sky-800 dark:border-slate-700 dark:text-sky-300">
                  <?= ($packResumo && $pessoasResumo !== false) ? ($packResumo['preco'] * $pessoasResumo) . ' €' : '—' ?>
                </dd>
              </dl>
              <p class="text-xs text-slate-500 dark:text-slate-400">Valor indicativo: o preço final depende das datas e da disponibilidade.</p>
            </div>
          </section>

          <aside id="agencia" aria-labelledby="t-agencia" class="flex flex-col gap-4">
            <h2 id="t-agencia" class="font-bold tracking-tight text-sky-950 text-lg dark:text-sky-100">A agência</h2>
            <address class="not-italic flex flex-col gap-3">
              <div class="card">
                <p class="text-xs uppercase tracking-widest text-slate-500 dark:text-slate-400">Email</p>
                <a href="mailto:ola@malapronta.pt" class="font-medium text-sky-700 hover:underline dark:text-sky-300"
                  >ola@malapronta.pt</a
                >
              </div>
              <div class="card">
                <p class="text-xs uppercase tracking-widest text-slate-500 dark:text-slate-400">Telefone</p>
                <a href="tel:+351239000000" class="font-medium text-sky-700 hover:underline dark:text-sky-300"
                  >+351 239 000 000</a
                >
              </div>
              <div class="card">
                <p class="text-xs uppercase tracking-widest text-slate-500 dark:text-slate-400">Loja</p>
                <p class="font-medium">Coimbra</p>
                <p class="text-sm text-slate-600 dark:text-slate-300">Segunda a sexta, 9h–19h</p>
              </div>
            </address>
          </aside>
        </div>
      </div>
    </main>

    <?php require __DIR__ . '/inc/footer.php'; ?>
  </body>
</html>
