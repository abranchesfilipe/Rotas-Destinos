<?php
session_start();

// Só permite reservar se tiver sessão iniciada
if (!isset($_SESSION['utilizador_id'])) {
    header("Location: entrar.php?aviso=reservar");
    exit;
}

require __DIR__ . "/bd/ligacao.php";
$destino = $bd->query("SELECT * FROM destinos WHERE id = 1")->fetch();

$erros = [];
$reservaFeita = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome_cliente'] ?? '');
    $email = trim($_POST['email_cliente'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $dataPartida = trim($_POST['data_partida'] ?? '');
    $numPessoas = (int) ($_POST['num_pessoas'] ?? 0);
    $observacoes = trim($_POST['observacoes'] ?? '');

    // Validação das caixas obrigatórias no servidor
    if ($nome === '') $erros[] = "O nome completo é obrigatório.";
    if ($email === '') $erros[] = "O email é obrigatório.";
    if ($telefone === '') $erros[] = "O telefone é obrigatório.";
    if ($dataPartida === '') $erros[] = "A data de partida é obrigatória.";
    if ($numPessoas < 1) $erros[] = "Indique pelo menos 1 pessoa.";

    if (empty($erros)) {
        $precoTotal = $numPessoas * $destino['preco'];

        $stmt = $bd->prepare("INSERT INTO reservas (utilizador_id, destino_id, nome_cliente, email_cliente, telefone, data_partida, num_pessoas, preco_total, observacoes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['utilizador_id'],
            $destino['id'],
            $nome,
            $email,
            $telefone,
            $dataPartida,
            $numPessoas,
            $precoTotal,
            $observacoes
        ]);

        $reservaFeita = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reservar Viagem · Rotas & Destinos</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="js/menu.js" defer></script>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen flex flex-col">

  <?php require __DIR__ . "/inc/cabecalho.php"; ?>

  <main class="flex-1 mx-auto max-w-2xl w-full px-4 py-8 flex flex-col gap-6">
    <div>
      <h1 class="text-3xl font-bold">Reservar: <?= htmlspecialchars($destino['titulo']) ?></h1>
      <p class="text-slate-600 text-sm mt-1">Os campos assinalados com <span class="text-red-600 font-bold">*</span> são obrigatórios.</p>
    </div>

    <?php if ($reservaFeita): ?>
      <div class="rounded-lg border border-emerald-300 bg-emerald-50 p-6 text-emerald-900 flex flex-col gap-3">
        <h2 class="text-xl font-bold">Reserva registada com sucesso!</h2>
        <p class="text-sm">O seu pedido de reserva para os Açores foi guardado e encontra-se pendente de confirmação.</p>
        <div>
          <a href="minhas-reservas.php" class="inline-block rounded bg-emerald-700 text-white text-sm font-semibold px-4 py-2 hover:bg-emerald-800">Ver as minhas reservas</a>
        </div>
      </div>
    <?php else: ?>

      <?php if (!empty($erros)): ?>
        <div class="rounded border border-red-300 bg-red-50 p-4 text-sm text-red-800">
          <ul class="list-disc pl-5">
            <?php foreach ($erros as $e): ?>
              <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form id="form-reserva" method="post" class="rounded-lg border border-slate-200 bg-white p-6 flex flex-col gap-4">
        <div>
          <label for="nome_cliente" class="block text-sm font-medium mb-1">Nome Completo <span class="text-red-600">*</span></label>
          <input id="nome_cliente" name="nome_cliente" type="text" required value="<?= htmlspecialchars($_SESSION['utilizador_nome'] ?? '') ?>" class="w-full rounded border border-slate-300 px-3 py-2">
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="email_cliente" class="block text-sm font-medium mb-1">Email <span class="text-red-600">*</span></label>
            <input id="email_cliente" name="email_cliente" type="email" required value="<?= htmlspecialchars($_SESSION['utilizador_email'] ?? '') ?>" class="w-full rounded border border-slate-300 px-3 py-2">
          </div>
          <div>
            <label for="telefone" class="block text-sm font-medium mb-1">Telefone <span class="text-red-600">*</span></label>
            <input id="telefone" name="telefone" type="tel" required placeholder="912 345 678" class="w-full rounded border border-slate-300 px-3 py-2">
          </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="data_partida" class="block text-sm font-medium mb-1">Data de Partida <span class="text-red-600">*</span></label>
            <input id="data_partida" name="data_partida" type="date" required min="<?= date('Y-m-d') ?>" class="w-full rounded border border-slate-300 px-3 py-2">
          </div>
          <div>
            <label for="num_pessoas" class="block text-sm font-medium mb-1">Número de Pessoas <span class="text-red-600">*</span></label>
            <input id="num_pessoas" name="num_pessoas" type="number" required min="1" max="10" value="1" class="w-full rounded border border-slate-300 px-3 py-2">
          </div>
        </div>

        <div>
          <label for="observacoes" class="block text-sm font-medium mb-1">Observações (opcional)</label>
          <textarea id="observacoes" name="observacoes" rows="3" placeholder="Ex.: Preferência de voo ou alojamento" class="w-full rounded border border-slate-300 px-3 py-2"></textarea>
        </div>

        <div class="rounded bg-slate-50 border border-slate-200 p-4 flex items-center justify-between">
          <span class="text-sm text-slate-600">Preço Total Estimado:</span>
          <span id="preco-total" class="text-2xl font-bold text-sky-800"><?= number_format($destino['preco'], 0, ',', '.') ?> €</span>
        </div>

        <button type="submit" class="rounded bg-sky-700 text-white font-bold py-3 hover:bg-sky-800">Confirmar Reserva</button>
      </form>
    <?php endif; ?>
  </main>

  <?php require __DIR__ . "/inc/rodape.php"; ?>

  <script>
    // Cálculo automático do preço total consoante o número de pessoas
    const precoUnitario = <?= (float) $destino['preco'] ?>;
    const inputPessoas = document.getElementById("num_pessoas");
    const spanTotal = document.getElementById("preco-total");

    if (inputPessoas && spanTotal) {
      inputPessoas.addEventListener("input", () => {
        const qtd = Math.max(1, parseInt(inputPessoas.value) || 1);
        spanTotal.textContent = (qtd * precoUnitario).toLocaleString("pt-PT") + " €";
      });
    }
  </script>
</body>
</html>