<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header class="bg-white border-b border-slate-200">
  <div class="mx-auto max-w-6xl px-4 py-3 flex flex-wrap items-center justify-between gap-4">
    <a href="index.php" class="flex items-center gap-3">
      <img src="img/logo.jpeg" alt="Rotas & Destinos" class="h-12 w-auto object-contain">
      <div>
        <span class="block font-bold text-lg text-slate-900 leading-tight">Rotas & Destinos</span>
        <span class="block text-xs text-slate-500 uppercase tracking-wider">Agência de Viagens</span>
      </div>
    </a>

    <button type="button" id="menu-botao" aria-expanded="false" aria-controls="menu-principal" class="md:hidden rounded border border-slate-300 px-3 py-1.5 text-sm font-medium">
      <span id="menu-icone">☰</span> Menu
    </button>

    <nav id="menu-principal" class="hidden md:block w-full md:w-auto">
      <ul class="flex flex-col md:flex-row md:items-center gap-2 text-sm pt-3 md:pt-0 border-t md:border-0 border-slate-200">
        <li><a href="index.php" class="block rounded px-3 py-1.5 text-slate-700 hover:bg-slate-100">Início</a></li>
        <li><a href="index.php#destinos" class="block rounded px-3 py-1.5 text-slate-700 hover:bg-slate-100">Destinos</a></li>
        <li><a href="reservar.php" class="block rounded px-3 py-1.5 text-slate-700 hover:bg-slate-100">Reservar</a></li>
        <li><a href="contactos.php" class="block rounded px-3 py-1.5 text-slate-700 hover:bg-slate-100">Contactos</a></li>

        <?php if (isset($_SESSION['utilizador_id'])): ?>
          <li><a href="minhas-reservas.php" class="block rounded px-3 py-1.5 bg-sky-50 text-sky-800 font-medium">Minhas Reservas</a></li>
          <li><a href="sair.php" class="block rounded px-3 py-1.5 border border-slate-300 text-slate-700 hover:bg-slate-100">Sair (<?= htmlspecialchars($_SESSION['utilizador_nome']) ?>)</a></li>
        <?php else: ?>
          <li><a href="entrar.php" class="block rounded px-3 py-1.5 bg-sky-700 text-white font-medium hover:bg-sky-800">Entrar / Registar</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</header>