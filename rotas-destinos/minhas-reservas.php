<?php
session_start();
if (!isset($_SESSION['utilizador_id'])) {
    header("Location: entrar.php");
    exit;
}

require __DIR__ . "/bd/ligacao.php";

$stmt = $bd->prepare("
    SELECT r.*, d.titulo AS destino_titulo
    FROM reservas r
    JOIN destinos d ON r.destino_id = d.id
    WHERE r.utilizador_id = ?
    ORDER BY r.id DESC
");
$stmt->execute([$_SESSION['utilizador_id']]);
$reservas = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Minhas Reservas · Rotas & Destinos</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="js/menu.js" defer></script>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen flex flex-col">

  <?php require __DIR__ . "/inc/cabecalho.php"; ?>

  <main class="flex-1 mx-auto max-w-5xl w-full px-4 py-8 flex flex-col gap-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">As Minhas Reservas</h1>
      <a href="reservar.php" class="rounded bg-sky-700 text-white text-sm font-semibold px-4 py-2 hover:bg-sky-800">+ Nova Reserva</a>
    </div>

    <?php if (empty($reservas)): ?>
      <p class="rounded border border-slate-200 bg-white p-6 text-slate-600">Ainda não efetuou nenhuma reserva.</p>
    <?php else: ?>
      <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
        <table class="w-full text-sm text-left">
          <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
              <th class="p-3">Destino</th>
              <th class="p-3">Data Partida</th>
              <th class="p-3">Pessoas</th>
              <th class="p-3">Total</th>
              <th class="p-3">Estado</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200">
            <?php foreach ($reservas as $r): ?>
              <tr>
                <td class="p-3 font-semibold"><?= htmlspecialchars($r['destino_titulo']) ?></td>
                <td class="p-3"><?= htmlspecialchars($r['data_partida']) ?></td>
                <td class="p-3"><?= (int) $r['num_pessoas'] ?></td>
                <td class="p-3 font-semibold"><?= number_format($r['preco_total'], 0, ',', '.') ?> €</td>
                <td class="p-3">
                  <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold <?= $r['estado'] === 'Confirmada' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' ?>">
                    <?= htmlspecialchars($r['estado']) ?>
                  </span>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </main>

  <?php require __DIR__ . "/inc/rodape.php"; ?>
</body>
</html>