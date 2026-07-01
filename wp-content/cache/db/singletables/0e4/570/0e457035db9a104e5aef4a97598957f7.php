amEj<?php exit; ?>a:6:{s:10:"last_error";s:0:"";s:10:"last_query";s:158:"
				SELECT id, code, scope, active, priority
				FROM wp_snippets
				WHERE scope IN ('head-content','footer-content') AND active=1
				ORDER BY priority, id";s:11:"last_result";a:2:{i:0;O:8:"stdClass":5:{s:2:"id";s:1:"8";s:4:"code";s:2865:"<style>
/* =========================
   HEADER EDUTECH - UTN
========================= */

/* Ocultar logo original del tema */
.main-menu-wrapper .logo img {
  display: none !important;
}

/* Contenedor header */
.main-menu-wrapper {
  position: relative;
}

.main-menu-wrapper .container {
  display: flex;
  align-items: center;
  min-height: 90px;
}

/* =========================
   LOGO UTN
========================= */
.utn-logo-js {
  margin-right: 20px;
  flex-shrink: 0;
  display: flex;
  align-items: center;
}

.utn-logo-js img {
  height: 59px;
  width: auto;
  max-height: 59px;
  display: block;
}

/* Menú desktop */
.main-navigation {
  margin-left: auto;
}

/* =========================
   HAMBURGUESA EDUTECH
========================= */
.main-menu-wrapper .navbar-toggle {
  display: block !important;
  position: absolute;
  right: 15px;
  top: 50%;
  transform: translateY(-50%);
  font-size: 26px;
  background: transparent;
  border: none;
  cursor: pointer;
  z-index: 9999;
  color: #ffffff;
  line-height: 1;
}

/* =========================
   MOBILE MENU
========================= */
@media (min-width: 769px) {
  /* En desktop NO se muestra la hamburguesa */
  .main-menu-wrapper .navbar-toggle {
    display: none !important;
  }
}

@media (max-width: 768px) {

  .main-menu-wrapper .container {
    min-height: 70px;
  }

  /* Logo móvil */
  .utn-logo-js {
    margin: 0;
    padding-left: 15px;
  }

  .utn-logo-js img {
    height: 56px;
    max-height: 56px;
  }

  /* Menú oculto por defecto */
  #navbar-collapse-1 {
    display: none;
    width: 100%;
    background: #b00000; /* rojo UTN */
  }

  /* Menú visible */
  #navbar-collapse-1.open {
    display: block;
  }
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {

  /* ===== INSERTAR LOGO ===== */
  const navContainer = document.querySelector(".main-menu-wrapper .container");
  if (navContainer && !document.querySelector(".utn-logo-js")) {

    const pathParts = window.location.pathname.split("/").filter(Boolean);
    const siteBase = pathParts.length ? "/" + pathParts[0] : "";

    const logoDiv = document.createElement("div");
    logoDiv.className = "utn-logo-js";
    logoDiv.innerHTML = `
      <a href="${siteBase}/">
        <img
          src="${siteBase}/wp-content/uploads/2021/06/logo-utn.png"
          alt="Universidad Técnica del Norte">
      </a>
    `;

    navContainer.prepend(logoDiv);
  }

  /* ===== TOGGLE MENÚ ===== */
  const toggleBtn = document.querySelector(".navbar-toggle");
  const menu = document.querySelector("#navbar-collapse-1");

  if (!toggleBtn || !menu) return;

  toggleBtn.addEventListener("click", function () {
    const isOpen = menu.classList.contains("open");

    menu.classList.toggle("open");
    toggleBtn.setAttribute("aria-expanded", String(!isOpen));
  });

});
</script>
";s:5:"scope";s:12:"head-content";s:6:"active";s:1:"1";s:8:"priority";s:2:"10";}i:1;O:8:"stdClass":5:{s:2:"id";s:1:"9";s:4:"code";s:919:"<script>
document.addEventListener("DOMContentLoaded", function () {

    const parents = document.querySelectorAll(".menu-item-has-children");

    parents.forEach(function(item) {

        const link = item.querySelector("a");
        const submenu = item.querySelector(".sub-menu");

        if (!link || !submenu) return;

        // Cuando recibe foco con TAB
        link.addEventListener("focus", function() {
            submenu.style.display = "block";
            link.setAttribute("aria-expanded", "true");
        });

        // Cuando sale completamente del menú
        item.addEventListener("focusout", function() {
            setTimeout(() => {
                if (!item.contains(document.activeElement)) {
                    submenu.style.display = "none";
                    link.setAttribute("aria-expanded", "false");
                }
            }, 100);
        });

    });

});
</script>

";s:5:"scope";s:14:"footer-content";s:6:"active";s:1:"1";s:8:"priority";s:2:"10";}}s:8:"col_info";a:5:{i:0;O:8:"stdClass":13:{s:4:"name";s:2:"id";s:7:"orgname";s:2:"id";s:5:"table";s:11:"wp_snippets";s:8:"orgtable";s:11:"wp_snippets";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:20;s:9:"charsetnr";i:63;s:5:"flags";i:49667;s:4:"type";i:8;s:8:"decimals";i:0;}i:1;O:8:"stdClass":13:{s:4:"name";s:4:"code";s:7:"orgname";s:4:"code";s:5:"table";s:11:"wp_snippets";s:8:"orgtable";s:11:"wp_snippets";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:4294967295;s:9:"charsetnr";i:246;s:5:"flags";i:4113;s:4:"type";i:252;s:8:"decimals";i:0;}i:2;O:8:"stdClass":13:{s:4:"name";s:5:"scope";s:7:"orgname";s:5:"scope";s:5:"table";s:11:"wp_snippets";s:8:"orgtable";s:11:"wp_snippets";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:60;s:9:"charsetnr";i:246;s:5:"flags";i:16393;s:4:"type";i:253;s:8:"decimals";i:0;}i:3;O:8:"stdClass":13:{s:4:"name";s:6:"active";s:7:"orgname";s:6:"active";s:5:"table";s:11:"wp_snippets";s:8:"orgtable";s:11:"wp_snippets";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:1;s:9:"charsetnr";i:63;s:5:"flags";i:49161;s:4:"type";i:1;s:8:"decimals";i:0;}i:4;O:8:"stdClass":13:{s:4:"name";s:8:"priority";s:7:"orgname";s:8:"priority";s:5:"table";s:11:"wp_snippets";s:8:"orgtable";s:11:"wp_snippets";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:6;s:9:"charsetnr";i:63;s:5:"flags";i:32769;s:4:"type";i:2;s:8:"decimals";i:0;}}s:8:"num_rows";i:2;s:10:"return_val";i:2;}