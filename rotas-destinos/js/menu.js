const botaoMenu = document.getElementById("menu-botao");
const menuPrincipal = document.getElementById("menu-principal");

if (botaoMenu && menuPrincipal) {
  botaoMenu.addEventListener("click", () => {
    const aberto = botaoMenu.getAttribute("aria-expanded") === "true";
    botaoMenu.setAttribute("aria-expanded", !aberto);
    menuPrincipal.classList.toggle("hidden");
  });
}