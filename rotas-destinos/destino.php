<?php
session_start();
require __DIR__ . "/bd/ligacao.php";

$destino = $bd->query("SELECT * FROM destinos WHERE id = 1")->fetch();

// Proteção caso a base de dados ainda não tenha sido criada
if (!$destino) {
    die("Destino não encontrado. Abre primeiro bd/criar-bd.php para criar a base de dados.");
}

// Mantém o botão RESERVAR visível, mas obriga a iniciar sessão antes de reservar
$linkReserva = isset($_SESSION['utilizador_id'])
    ? "reservar.php"
    : "entrar.php?aviso=reservar";
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($destino['titulo']) ?> · Rotas & Destinos</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="js/menu.js" defer></script>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen flex flex-col">

  <?php require __DIR__ . "/inc/cabecalho.php"; ?>

  <main class="flex-1 mx-auto max-w-6xl w-full px-4 py-8 flex flex-col gap-10">
    <nav class="text-sm text-slate-500">
      <a href="index.php" class="hover:underline">Início</a> ›
      <a href="index.php#destinos" class="hover:underline">Destinos</a> ›
      <span class="text-slate-900"><?= htmlspecialchars($destino['titulo']) ?></span>
    </nav>

    <!-- Galeria de Fotografias + Cartão do Pacote -->
    <section class="grid gap-8 lg:grid-cols-2 items-start">
      <div>
        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Galeria de Fotografias</h2>
        <img
          id="foto-principal"
          src="img/acores1.jpg"
          alt="Paisagem de São Miguel, Açores"
          class="w-full h-80 object-cover rounded-2xl border border-slate-200 bg-white"
        >
        <div class="grid grid-cols-4 gap-3 mt-3">
          <img src="img/acores2.jpg" alt="Foto 1" onclick="trocarFoto(this)" class="h-20 w-full object-cover rounded-xl cursor-pointer border border-slate-300 hover:border-sky-600">
          <img src="img/acores3.jpg" alt="Foto 2" onclick="trocarFoto(this)" class="h-20 w-full object-cover rounded-xl cursor-pointer border border-slate-300 hover:border-sky-600">
          <img src="img/acores4.jpg" alt="Foto 3" onclick="trocarFoto(this)" class="h-20 w-full object-cover rounded-xl cursor-pointer border border-slate-300 hover:border-sky-600">
          <img src="img/acores5.jpg" alt="Foto 4" onclick="trocarFoto(this)" class="h-20 w-full object-cover rounded-xl cursor-pointer border border-slate-300 hover:border-sky-600">
        </div>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 flex flex-col justify-between gap-6">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-sky-700"><?= htmlspecialchars($destino['duracao']) ?> · <?= htmlspecialchars($destino['subtitulo']) ?></p>
          <h1 class="text-3xl font-bold text-sky-800 mt-1"><?= htmlspecialchars($destino['titulo']) ?></h1>
          <p class="text-slate-600 mt-3"><?= htmlspecialchars($destino['descricao']) ?></p>
        </div>

        <div class="flex flex-wrap items-end justify-between gap-6 pt-4 border-t border-slate-100">
          <div>
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">O que inclui</h2>
            <ul class="text-sm text-slate-600 space-y-1">
              <li>• Alojamento selecionado</li>
              <li>• Pequenos-almoços diários</li>
              <li>• Passeios e experiências locais</li>
              <li>• Transferes de aeroporto</li>
            </ul>
          </div>

          <div class="text-right">
            <span class="block text-xs text-slate-500">A partir de</span>
            <span class="text-3xl font-bold text-sky-800">€ <?= number_format($destino['preco'], 0, ',', '.') ?></span>
            <span class="block text-xs text-slate-400">por pessoa</span>
          </div>
        </div>

        <div class="flex flex-col sm:items-end gap-2 pt-2">
          <a href="<?= $linkReserva ?>" class="inline-block text-center rounded-lg bg-amber-600 text-white font-bold px-8 py-3 hover:bg-amber-700">
            RESERVAR
          </a>
          <?php if (!isset($_SESSION['utilizador_id'])): ?>
            <p class="text-xs text-slate-500">Precisa de iniciar sessão para concluir a reserva.</p>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- Itinerário -->
    <section class="flex flex-col gap-4">
      <h2 class="text-2xl font-bold text-sky-900 uppercase tracking-tight">Itinerário</h2>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5">
          <p class="text-xs font-bold text-sky-700 uppercase">Dia 1</p>
          <h3 class="font-bold mt-1">Chegada a Ponta Delgada</h3>
          <p class="text-sm text-slate-600 mt-1">Receção no aeroporto, transfer, check-in no alojamento e tempo livre para explorar o centro histórico e a marina.</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
          <p class="text-xs font-bold text-sky-700 uppercase">Dia 2</p>
          <h3 class="font-bold mt-1">Lagoa das Sete Cidades</h3>
          <p class="text-sm text-slate-600 mt-1">Visita aos miradouros da Vista do Rei e Boca do Inferno, passeio junto às lagoas Azul e Verde e costa oeste.</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
          <p class="text-xs font-bold text-sky-700 uppercase">Dia 3</p>
          <h3 class="font-bold mt-1">Furnas e águas termais</h3>
          <p class="text-sm text-slate-600 mt-1">Caldeiras vulcânicas, gastronomia local com o típico cozido das Furnas e tarde relaxante em águas termais.</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
          <p class="text-xs font-bold text-sky-700 uppercase">Dia 4</p>
          <h3 class="font-bold mt-1">Ilhéu de Vila Franca</h3>
          <p class="text-sm text-slate-600 mt-1">Passagem por Vila Franca do Campo, vista panorâmica para o ilhéu, tempo livre e regresso.</p>
        </div>
      </div>
    </section>

    <!-- Mais detalhes da viagem -->
    <section class="flex flex-col gap-4">
      <h2 class="text-2xl font-bold text-sky-900">Mais detalhes da viagem</h2>
      <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5">
          <h3 class="font-bold mb-1">Alojamento e regime</h3>
          <p class="text-sm text-slate-600">Hotel 4★ em Ponta Delgada com pequeno-almoço buffet incluído e Wi-Fi gratuito.</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
          <h3 class="font-bold mb-1">Transporte e visitas</h3>
          <p class="text-sm text-slate-600">Transferes de ida e volta do aeroporto incluídos e deslocações para os passeios com acompanhamento de guia local.</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
          <h3 class="font-bold mb-1">Não incluído e dicas</h3>
          <p class="text-sm text-slate-600">Voos, almoços/jantares e despesas pessoais não incluídos. Levar calçado confortável e fato de banho para as termas.</p>
        </div>
      </div>
    </section>
  </main>

  <?php require __DIR__ . "/inc/rodape.php"; ?>

  <script>
    // Troca a foto principal com a miniatura clicada (mantém as 5 fotos disponíveis)
    function trocarFoto(miniatura) {
      const principal = document.getElementById("foto-principal");
      const anterior = principal.src;
      principal.src = miniatura.src;
      miniatura.src = anterior;
    }
  </script>
</body>
</html>