
<?php
session_start();
require __DIR__ . "/bd/ligacao.php";

// Buscar o preço atualizado dos Açores na base de dados
$acores = $bd->query("SELECT * FROM destinos WHERE id = 1")->fetch();
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Início · Rotas & Destinos</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="js/menu.js" defer></script>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen flex flex-col">

  <?php require __DIR__ . "/inc/cabecalho.php"; ?>

  <main class="flex-1">
    <!-- Banner simples com barra de pesquisa -->
    <section class="bg-sky-800 text-white py-12 px-4">
      <div class="mx-auto max-w-4xl text-center flex flex-col gap-4">
        <h1 class="text-3xl sm:text-4xl font-bold">Descubra o seu próximo destino</h1>
        <p class="text-sky-100">Explore os nossos pacotes turísticos e planeie as suas próximas férias.</p>
        <div class="mx-auto w-full max-w-lg flex gap-2 mt-2">
          <input id="pesquisa-destino" type="text" placeholder="Pesquisar destino (ex.: Açores, Paris, Grécia)..." class="w-full rounded px-4 py-2.5 text-slate-900 focus:outline-none">
          <button type="button" id="btn-pesquisar" class="rounded bg-slate-900 px-5 py-2.5 font-semibold hover:bg-slate-700">Pesquisar</button>
        </div>
      </div>
    </section>

    <!-- Viagens Populares (3 destinos) -->
    <section id="destinos" class="mx-auto max-w-6xl px-4 py-10">
      <h2 class="text-2xl font-bold text-center mb-8">Viagens Populares</h2>

      <div id="lista-destinos" class="grid gap-6 md:grid-cols-3">
        <!-- 1. AÇORES (Único destino funcional) -->
        <article data-nome="açores sao miguel portugal" class="cartao-destino rounded-lg border border-slate-200 bg-white overflow-hidden flex flex-col">
          <img src="img/acores1.jpg" alt="Açores - São Miguel" class="h-52 w-full object-cover">
          <div class="p-5 flex-1 flex flex-col justify-between gap-4">
            <div>
              <span class="inline-block rounded bg-emerald-100 text-emerald-800 text-xs font-semibold px-2 py-0.5 mb-2">Disponível</span>
              <h3 class="text-xl font-bold"><?= htmlspecialchars($acores['titulo']) ?></h3>
              <p class="text-sm text-slate-500 mt-1"><?= htmlspecialchars($acores['duracao']) ?></p>
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
              <p class="font-bold text-sky-800">A partir de <?= number_format($acores['preco'], 0, ',', '.') ?> €</p>
              <a href="destino.php" class="rounded bg-sky-700 text-white text-sm font-semibold px-4 py-2 hover:bg-sky-800">Ver detalhes</a>
            </div>
          </div>
        </article>

        <!-- 2. PARIS (Apenas ilustrativo) -->
        <article data-nome="paris franca" class="cartao-destino rounded-lg border border-slate-200 bg-white overflow-hidden flex flex-col">
          <img src="img/paris.jpeg" alt="Paris, França" class="h-52 w-full object-cover">
          <div class="p-5 flex-1 flex flex-col justify-between gap-4">
            <div>
              <span class="inline-block rounded bg-slate-100 text-slate-600 text-xs font-semibold px-2 py-0.5 mb-2">Brevemente</span>
              <h3 class="text-xl font-bold">Paris, França</h3>
              <p class="text-sm text-slate-500 mt-1">4 Dias / 3 Noites</p>
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
              <p class="font-bold text-slate-700">A partir de 299 €</p>
              <button type="button" onclick="alert('De momento apenas o destino Açores tem página de detalhes disponível.')" class="rounded border border-slate-300 bg-slate-100 text-slate-600 text-sm font-medium px-4 py-2 hover:bg-slate-200">Ver detalhes</button>
            </div>
          </div>
        </article>

        <!-- 3. GRÉCIA (Apenas ilustrativo) -->
        <article data-nome="santorini grecia" class="cartao-destino rounded-lg border border-slate-200 bg-white overflow-hidden flex flex-col">
          <img src="img/grecia.jpeg" alt="Santorini, Grécia" class="h-52 w-full object-cover">
          <div class="p-5 flex-1 flex flex-col justify-between gap-4">
            <div>
              <span class="inline-block rounded bg-slate-100 text-slate-600 text-xs font-semibold px-2 py-0.5 mb-2">Brevemente</span>
              <h3 class="text-xl font-bold">Santorini, Grécia</h3>
              <p class="text-sm text-slate-500 mt-1">5 Dias / 4 Noites</p>
            </div>
            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
              <p class="font-bold text-slate-700">A partir de 449 €</p>
              <button type="button" onclick="alert('De momento apenas o destino Açores tem página de detalhes disponível.')" class="rounded border border-slate-300 bg-slate-100 text-slate-600 text-sm font-medium px-4 py-2 hover:bg-slate-200">Ver detalhes</button>
            </div>
          </div>
        </article>
      </div>
    </section>
  </main>

  <?php require __DIR__ . "/inc/rodape.php"; ?>

  <script>
    // Filtro simples na barra de pesquisa da página inicial
    const inputPesquisa = document.getElementById("pesquisa-destino");
    const btnPesquisar = document.getElementById("btn-pesquisar");
    const cartoes = document.querySelectorAll(".cartao-destino");

    function filtrarDestinos() {
      const termo = inputPesquisa.value.toLowerCase().trim();
      cartoes.forEach(cartao => {
        const nome = cartao.getAttribute("data-nome");
        cartao.style.display = nome.includes(termo) ? "flex" : "none";
      });
    }

    btnPesquisar.addEventListener("click", filtrarDestinos);
    inputPesquisa.addEventListener("keyup", filtrarDestinos);
  </script>
</body>
</html>