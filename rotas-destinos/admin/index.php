<?php
require __DIR__ . "/verificar.php";
require __DIR__ . "/../bd/ligacao.php";

$mensagem = "";

// 1. Confirmar reserva
if (isset($_GET['confirmar'])) {
    $stmt = $bd->prepare("UPDATE reservas SET estado = 'Confirmada' WHERE id = ?");
    $stmt->execute([(int) $_GET['confirmar']]);
    $mensagem = "Reserva confirmada!";
}

// 2. Apagar reserva
if (isset($_GET['apagar'])) {
    $stmt = $bd->prepare("DELETE FROM reservas WHERE id = ?");
    $stmt->execute([(int) $_GET['apagar']]);
    $mensagem = "Reserva removida.";
}

// 3. Atualizar preço ou descrição do pacote Açores
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $preco = (float) $_POST['preco'];
    $descricao = trim($_POST['descricao']);
    $stmt = $bd->prepare("UPDATE destinos SET preco = ?, descricao = ? WHERE id = 1");
    $stmt->execute([$preco, $descricao]);
    $mensagem = "Dados do pacote Açores atualizados!";
}

$destino = $bd->query("SELECT * FROM destinos WHERE id = 1")->fetch();
$reservas = $bd->query("SELECT * FROM reservas ORDER BY id DESC")->fetchAll();
$totalFaturado = $bd->query("SELECT COALESCE(SUM(preco_total), 0) FROM reservas")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Administração · Rotas & Destinos</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen flex flex-col">

  <header class="bg-slate-900 text-white">
    <div class="mx-auto max-w-6xl px-4 py-4 flex items-center justify-between">
      <span class="font-bold text-lg">Admin · Rotas & Destinos</span>
      <div class="flex items-center gap-4 text-sm">
        <a href="../index.php" class="text-slate-300 hover:underline">Ver Site</a>
        <a href="sair.php" class="rounded bg-red-600 px-3 py-1 font-medium hover:bg-red-700">Sair</a>
      </div>
    </div>
  </header>

  <main class="flex-1 mx-auto max-w-6xl w-full px-4 py-8 flex flex-col gap-8">
    <?php if ($mensagem): ?>
      <div class="rounded border border-emerald-300 bg-emerald-50 p-3 text-sm text-emerald-800"><?= htmlspecialchars($mensagem) ?></div>
    <?php endif; ?>

    <!-- Resumo -->
    <div class="grid gap-4 sm:grid-cols-3">
      <div class="rounded-lg border border-slate-200 bg-white p-4">
        <p class="text-xs uppercase text-slate-500">Total de Reservas</p>
        <p class="text-3xl font-bold mt-1"><?= count($reservas) ?></p>
      </div>
      <div class="rounded-lg border border-slate-200 bg-white p-4">
        <p class="text-xs uppercase text-slate-500">Valor Total em Reservas</p>
        <p class="text-3xl font-bold mt-1"><?= number_format($totalFaturado, 0, ',', '.') ?> €</p>
      </div>
      <div class="rounded-lg border border-slate-200 bg-white p-4">
        <p class="text-xs uppercase text-slate-500">Preço Atual (Açores)</p>
        <p class="text-3xl font-bold mt-1"><?= number_format($destino['preco'], 0, ',', '.') ?> €</p>
      </div>
    </div>

    <!-- Editar Pacote Açores -->
    <section class="rounded-lg border border-slate-200 bg-white p-6">
      <h2 class="text-xl font-bold mb-4">Editar Pacote: <?= htmlspecialchars($destino['titulo']) ?></h2>
      <form method="post" class="grid gap-4 sm:grid-cols-4 items-end">
        <div>
          <label class="block text-sm font-medium mb-1">Preço por Pessoa (€)</label>
          <input type="number" name="preco" step="1" required value="<?= htmlspecialchars($destino['preco']) ?>" class="w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div class="sm:col-span-2">
          <label class="block text-sm font-medium mb-1">Descrição</label>
          <input type="text" name="descricao" required value="<?= htmlspecialchars($destino['descricao']) ?>" class="w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <button type="submit" class="rounded bg-sky-700 text-white font-semibold py-2 px-4 hover:bg-sky-800">Guardar Alterações</button>
      </form>
    </section>

    <!-- Tabela de Reservas -->
    <section class="rounded-lg border border-slate-200 bg-white p-6">
      <h2 class="text-xl font-bold mb-4">Reservas de Clientes</h2>
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
          <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
              <th class="p-3">Cliente</th>
              <th class="p-3">Contacto</th>
              <th class="p-3">Partida</th>
              <th class="p-3">Pessoas</th>
              <th class="p-3">Total</th>
              <th class="p-3">Estado</th>
              <th class="p-3 text-right">Ações</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200">
            <?php foreach ($reservas as $r): ?>
              <tr>
                <td class="p-3 font-medium"><?= htmlspecialchars($r['nome_cliente']) ?></td>
                <td class="p-3 text-slate-600"><?= htmlspecialchars($r['email_cliente']) ?><br><?= htmlspecialchars($r['telefone']) ?></td>
                <td class="p-3"><?= htmlspecialchars($r['data_partida']) ?></td>
                <td class="p-3"><?= (int) $r['num_pessoas'] ?></td>
                <td class="p-3 font-bold"><?= number_format($r['preco_total'], 0, ',', '.') ?> €</td>
                <td class="p-3">
                  <span class="rounded-full px-2 py-0.5 text-xs font-semibold <?= $r['estado'] === 'Confirmada' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' ?>">
                    <?= htmlspecialchars($r['estado']) ?>
                  </span>
                </td>
                <td class="p-3 text-right space-x-2">
                  <?php if ($r['estado'] !== 'Confirmada'): ?>
                    <a href="?confirmar=<?= $r['id'] ?>" class="text-emerald-700 font-semibold hover:underline">Confirmar</a>
                  <?php endif; ?>
                  <a href="?apagar=<?= $r['id'] ?>" onclick="return confirm('Apagar esta reserva?')" class="text-red-700 font-semibold hover:underline">Apagar</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>

</body>
</html>