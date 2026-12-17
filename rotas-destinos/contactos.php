<?php
session_start();
$enviado = ($_SERVER['REQUEST_METHOD'] === 'POST');
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contactos · Rotas & Destinos</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="js/menu.js" defer></script>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen flex flex-col">

  <?php require __DIR__ . "/inc/cabecalho.php"; ?>

  <main class="flex-1 mx-auto max-w-4xl w-full px-4 py-8 grid gap-8 md:grid-cols-2 items-start">
    <div class="rounded-lg border border-slate-200 bg-white p-6 flex flex-col gap-3">
      <h1 class="text-2xl font-bold">Contacte-nos</h1>
      <p class="text-sm text-slate-600">Tem dúvidas sobre a viagem aos Açores? Fale connosco.</p>
      <div class="text-sm space-y-1 pt-2 border-t border-slate-100">
        <p><strong>Morada:</strong> Rua das Viagens, 25, 1000-001 Lisboa</p>
        <p><strong>Telefone:</strong> +351 210 000 000</p>
        <p><strong>Email:</strong> geral@rotasedestinos.pt</p>
      </div>
    </div>

    <form method="post" class="rounded-lg border border-slate-200 bg-white p-6 flex flex-col gap-4">
      <?php if ($enviado): ?>
        <p class="rounded bg-emerald-50 border border-emerald-300 p-3 text-sm text-emerald-800">Mensagem enviada com sucesso!</p>
      <?php endif; ?>
      <div>
        <label class="block text-sm font-medium mb-1">Nome *</label>
        <input type="text" required class="w-full rounded border border-slate-300 px-3 py-2">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Email *</label>
        <input type="email" required class="w-full rounded border border-slate-300 px-3 py-2">
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Mensagem *</label>
        <textarea rows="3" required class="w-full rounded border border-slate-300 px-3 py-2"></textarea>
      </div>
      <button type="submit" class="rounded bg-sky-700 text-white font-semibold py-2.5 hover:bg-sky-800">Enviar Mensagem</button>
    </form>
  </main>

  <?php require __DIR__ . "/inc/rodape.php"; ?>
</body>
</html>