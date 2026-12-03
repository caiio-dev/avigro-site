document.addEventListener("DOMContentLoaded", function () {

    const navbar = document.querySelector(".navbar");

    if (!navbar) {
        return;
    }

    function atualizarNavbar() {

        if (window.scrollY > 50) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }

    }

    window.addEventListener("scroll", atualizarNavbar, { passive: true });

    atualizarNavbar();

    const botao = navbar.querySelector(".navbar-toggle");
    const menu = navbar.querySelector(".navbar-nav");

    if (!botao || !menu) {
        return;
    }

    const mobile = window.matchMedia("(max-width: 960px)");

    function definirMenu(aberto) {
        botao.setAttribute("aria-expanded", String(aberto));
        menu.hidden = mobile.matches && !aberto;
    }

    function ajustarLargura() {
        const focoNoMenu = menu.contains(document.activeElement);
        const focoNoBotao = document.activeElement === botao;
        botao.hidden = !mobile.matches;
        definirMenu(false);

        if (mobile.matches && focoNoMenu) {
            botao.focus();
        } else if (!mobile.matches && focoNoBotao) {
            menu.querySelector("a")?.focus();
        }
    }

    botao.addEventListener("click", function () {
        definirMenu(botao.getAttribute("aria-expanded") !== "true");
    });

    navbar.addEventListener("click", function (evento) {
        if (mobile.matches && evento.target.closest("a")) {
            definirMenu(false);
        }
    });

    document.addEventListener("keydown", function (evento) {
        if (evento.key === "Escape" && botao.getAttribute("aria-expanded") === "true") {
            definirMenu(false);
            botao.focus();
        }
    });

    mobile.addEventListener("change", ajustarLargura);
    navbar.classList.add("navbar-ready");
    ajustarLargura();

});
