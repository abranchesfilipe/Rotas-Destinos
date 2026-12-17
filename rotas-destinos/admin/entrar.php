<?php
session_start();
require __DIR__ . "/../bd/ligacao.php";

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $bd->prepare("SELECT * FROM utilizadores WHERE email = ? AND tipo = 'admin'");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_nome'] = $admin['nome'];
        header("Location: index.php");
        exit;
    } else {
        $erro = "Credenciais de administrador inválidas.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin · Rotas & Destinos</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="bg-slate-200 text-slate-900 min-h-screen flex items-center justify-center p-4">

  <form method="post" class="w-full max-w-sm rounded-lg border border-slate-300 bg-white p-6 flex flex-col gap-4">
    <div>
      <span class="text-xs uppercase tracking-wider text-sky-700 font-bold">Backoffice</span>
      <h1 class="text-2xl font-bold">Rotas & Destinos</h1>
    </div>

    <?php if ($erro): ?>
      <p class="rounded bg-red-50 border border-red-300 p-2.5 text-xs text-red-800"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <div>
      <label class="block text-sm font-medium mb-1">Email Admin</label>
      <input type="email" name="email" required placeholder="admin@rotas.pt" class="w-full rounded border border-slate-300 px-3 py-2">
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">Palavra-passe</label>
      <input type="password" name="password" required placeholder="admin123" class="w-full rounded border border-slate-300 px-3 py-2">
    </div>
    <button type="submit" class="rounded bg-slate-900 text-white font-semibold py-2.5 hover:bg-slate-700">Entrar no Painel</button>
    <a href="../index.php" class="text-center text-xs text-slate-500 hover:underline">← Voltar ao site público</a>
  </form>

</body>
</html>