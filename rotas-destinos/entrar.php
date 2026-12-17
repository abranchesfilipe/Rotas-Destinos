<?php
session_start();
require __DIR__ . "/bd/ligacao.php";

$erro = "";
$sucesso = "";

if (isset($_GET['aviso']) && $_GET['aviso'] === 'reservar') {
    $erro = "Precisa de iniciar sessão antes de fazer uma reserva.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    // LOGIN
    if ($acao === 'login') {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $bd->prepare("SELECT * FROM utilizadores WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['utilizador_id'] = $user['id'];
            $_SESSION['utilizador_nome'] = $user['nome'];
            $_SESSION['utilizador_email'] = $user['email'];
            header("Location: reservar.php");
            exit;
        } else {
            $erro = "Email ou palavra-passe incorretos.";
        }
    }

    // REGISTO DE NOVA CONTA
    if ($acao === 'registar') {
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($nome) || empty($email) || strlen($password) < 6) {
            $erro = "Preencha todos os campos (palavra-passe com mínimo 6 caracteres).";
        } else {
            try {
                $stmt = $bd->prepare("INSERT INTO utilizadores (nome, email, password, tipo) VALUES (?, ?, ?, 'cliente')");
                $stmt->execute([$nome, $email, password_hash($password, PASSWORD_DEFAULT)]);
                $sucesso = "Conta criada com sucesso! Já pode iniciar sessão.";
            } catch (PDOException $e) {
                $erro = "Esse email já se encontra registado.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Entrar · Rotas & Destinos</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="js/menu.js" defer></script>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen flex flex-col">

  <?php require __DIR__ . "/inc/cabecalho.php"; ?>

  <main class="flex-1 mx-auto max-w-4xl w-full px-4 py-10 flex flex-col gap-6">
    <?php if ($erro): ?>
      <div class="rounded border border-red-300 bg-red-50 p-4 text-sm text-red-800"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <?php if ($sucesso): ?>
      <div class="rounded border border-emerald-300 bg-emerald-50 p-4 text-sm text-emerald-800"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <div class="grid gap-8 md:grid-cols-2">
      <!-- Formulário de Login -->
      <form method="post" class="rounded-lg border border-slate-200 bg-white p-6 flex flex-col gap-4">
        <input type="hidden" name="acao" value="login">
        <h1 class="text-2xl font-bold">Iniciar Sessão</h1>
        <p class="text-sm text-slate-500">Entre na sua conta para reservar viagens.</p>

        <div>
          <label class="block text-sm font-medium mb-1">Email *</label>
          <input type="email" name="email" required placeholder="cliente@rotas.pt" class="w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Palavra-passe *</label>
          <input type="password" name="password" required placeholder="12345678" class="w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <button type="submit" class="rounded bg-sky-700 text-white font-semibold py-2.5 hover:bg-sky-800">Entrar</button>
      </form>

      <!-- Formulário de Registo -->
      <form method="post" class="rounded-lg border border-slate-200 bg-white p-6 flex flex-col gap-4">
        <input type="hidden" name="acao" value="registar">
        <h2 class="text-2xl font-bold">Criar Conta</h2>
        <p class="text-sm text-slate-500">Ainda não tem conta? Registe-se rapidamente.</p>

        <div>
          <label class="block text-sm font-medium mb-1">Nome Completo *</label>
          <input type="text" name="nome" required class="w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Email *</label>
          <input type="email" name="email" required class="w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Palavra-passe (mín. 6 caracteres) *</label>
          <input type="password" name="password" minlength="6" required class="w-full rounded border border-slate-300 px-3 py-2">
        </div>
        <button type="submit" class="rounded bg-slate-800 text-white font-semibold py-2.5 hover:bg-slate-700">Criar Conta</button>
      </form>
    </div>
  </main>

  <?php require __DIR__ . "/inc/rodape.php"; ?>
</body>
</html>