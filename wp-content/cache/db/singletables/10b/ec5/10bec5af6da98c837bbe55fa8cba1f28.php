amEj<?php exit; ?>a:6:{s:10:"last_error";s:0:"";s:10:"last_query";s:45:"SELECT * FROM wp_posts WHERE ID = 493 LIMIT 1";s:11:"last_result";a:1:{i:0;O:8:"stdClass":23:{s:2:"ID";s:3:"493";s:11:"post_author";s:1:"1";s:9:"post_date";s:19:"2026-01-14 23:08:34";s:13:"post_date_gmt";s:19:"2026-01-15 04:08:34";s:12:"post_content";s:25047:"/* =========================
   FOOTER EDUTECH - UTN
========================= */

footer#footer {
  background-color: #000 !important;
  color: #fff !important;
  padding: 60px 40px;
}

footer#footer .footer-container {
  max-width: 1200px;
  margin: 0 auto;
  display: grid !important;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 40px;
}

footer#footer h2 {
  color: #fff;
  font-size: 18px;
  margin-bottom: 15px;
  text-transform: uppercase;
}




footer#footer p,
footer#footer address {
  color: #ccc;
  line-height: 1.6;
  font-style: normal;
}

footer#footer ul {
  list-style: none;
  padding: 0;
  margin: 15px 0;
}

/* ===== ACCESIBILIDAD TECLADO ===== */

.menu-item-has-children:focus-within > .sub-menu {
  opacity: 1 !important;
  visibility: visible !important;
  transform: translateY(0) !important;
}

.menu-item-has-children:focus-within {
  background: red !important;
}

footer#footer ul li {
  margin-bottom: 8px;
}

footer#footer a {
  color: #fff !important;
  text-decoration: none;
}

footer#footer a:hover,
footer#footer a:focus {
  text-decoration: underline;
}

/* Redes sociales */
footer#footer .social-icons {
  display: flex;
  gap: 12px;
  margin-top: 15px;
}

footer#footer .social-icons li a {
  width: 40px;
  height: 40px;
  background: #222;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Boletín */
footer#footer .footer-post time {
  display: inline-block;
  background-color: #8B0000;
  color: #fff;
  padding: 6px 10px;
  font-size: 14px;
  margin-bottom: 8px;
}

/* =========================
   MEJORAS DE ACCESIBILIDAD
========================= */

/* 1️⃣ Botones Gutenberg con contraste correcto */
a.wp-block-button__link.has-background {
  background-color: #8B0000 !important;
  color: #FFFFFF !important;
}

/* 2️⃣ Texto fuerte con contraste adecuado */
.wp-block-columns.has-background strong {
  color: #111111 !important;
}

/* 3️⃣ Enlaces dentro de columnas con fondo */
.wp-block-columns.has-background a {
  color: #000000 !important;
  text-decoration: underline;
}

/* 4️⃣ Foco visible para teclado (TAB) */
a:focus,
button:focus {
  outline: 3px solid #FFD700;
  outline-offset: 2px;
}

/* 5️⃣ Evitar grises heredados del tema */
p,
span {
  color: #111111;
}

/* 6️⃣ Cover / banner a ancho completo */
.wp-block-cover,
.wp-block-cover__inner-container {
  max-width: 100% !important;
  width: 100% !important;
}

/* 7️⃣ Quitar limitación de ancho del tema */
.entry-content,
.wp-site-blocks {
  max-width: 100% !important;
}

/* FIX SLIDER HOME EDUTECH - ANCHO COMPLETO */
.page-id-2 .wp-block-cover,
.page-id-2 .home-slider,
.page-id-2 .banner-section {
  width: 100vw;
  max-width: 100vw;
  margin-left: calc(-50vw + 50%);
}

/* Eliminar overlay negro vacío del header SOLO en Inicio */
.home .opacity {
  display: none !important;
}

/* ELIMINAR COMPLETAMENTE EL BANNER DEL TEMA EDUTECH EN INICIO */
.home section.page-title-area {
  display: none !important;
}

/* Compensar header fijo en la página de inicio */
.home #content,
.home main,
.home .site-content {
  padding-top: 140px;
}

/* ===== FIX DEFINITIVO ESPACIO BLANCO HOME - EDUTECH + GUTENBERG ===== */

/* Quitar cualquier empuje superior en la página de inicio */
.home .site-content,
.home #content,
.home main {
    padding-top: 0 !important;
    margin-top: 0 !important;
}

/* Eliminar completamente el banner / título de página del tema */
.home .page-header,
.home .page-title-area,
.home section.page-title-area,
.home .page-title,
.home .edutech-page-title,
.home .breadcrumb,
.home .breadcrumbs {
    display: none !important;
    height: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
}

/* Pegar el primer bloque Gutenberg directamente al header */
.home .wp-site-blocks > *:first-child,
.home .entry-content > *:first-child {
    margin-top: 0 !important;
    padding-top: 0 !important;
}

/* Eliminar márgenes residuales del header */
.site-header,
header {
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
}

@media (max-width: 768px) {
  header,
  .inner-header,
  .site-header {
    min-height: auto !important;
    padding: 10px 0 !important;
  }
}

/* =========================
   FIX HEADER + MENU MOVIL UTN
========================= */

@media (max-width: 991px) {

  /* Reset general */
  html, body {
    margin: 0;
    padding: 0;
    overflow-x: hidden;
  }

  /* HEADER */
  .site-header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    background: #c8191e;
    z-index: 9999;
  }

  .main-menu-wrapper {
    padding: 6px 12px !important;
  }

  .container {
    padding-left: 0 !important;
    padding-right: 0 !important;
  }

  /* Logo */
  .site-logo img {
    max-height: 48px;
    width: auto;
    height: auto;
    object-fit: contain;
  }

  /* Header interno: logo + hamburguesa */
  .navbar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
  }

  /* Botón hamburguesa */
  .navbar-toggle {
    margin: 0 !important;
    padding: 6px 8px;
    border: 2px solid #fff;
    background: transparent;
  }

  .navbar-toggle .icon-bar {
    background-color: #fff;
  }

  /* =====================
     MENU DESPLEGABLE
  ===================== */

  #navbar-collapse-1 {
    display: none;
    position: fixed;
    top: 64px; /* justo debajo del header */
    left: 0;
    width: 100%;
    background: #c8191e;
    padding: 0;
  }

  #navbar-collapse-1.utn-open {
    display: block;
  }

  /* Lista */
  .navbar-nav {
    margin: 0;
    padding: 0;
    width: 100%;
  }

  .navbar-nav > li {
    width: 100%;
    border-bottom: 1px solid rgba(255,255,255,0.3);
  }

  .navbar-nav > li > a {
    padding: 12px 16px;
    font-size: 14px;
    color: #fff;
    font-weight: 600;
    text-transform: uppercase;
  }

  /* Submenús */
  .navbar-nav li.dropdown > ul.dropdown-menu {
    position: static;
    background: #c8191e;
    border: none;
    box-shadow: none;
    display: none;
  }

  .navbar-nav li.dropdown.open > ul.dropdown-menu {
    display: block;
  }

  .navbar-nav li.dropdown ul li a {
    padding: 10px 32px;
    font-size: 13px;
    color: #fff;
  }

  /* Flecha */
  .navbar-nav li.dropdown > a::after {
    content: "▾";
    position: absolute;
    right: 16px;
  }

  /* Empujar contenido */
  .main-page-wrapper {
    margin-top: 64px;
  }
}

@media (max-width: 991px) {
  .navbar-toggle {
    display: block !important;
  }

  #navbar-collapse-1 {
    display: none;
  }

  #navbar-collapse-1.utn-open {
    display: block;
  }
}

/* ===============================
   MENU MOVIL UTN – ESTILO ORIGINAL
=============================== */
@media (max-width: 991px) {

  /* Header fijo compacto */
  .site-header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 56px;
    background: #c8191e;
    z-index: 9999;
    padding: 0 14px;
    display: flex;
    align-items: center;
  }

  /* Logo UTN */
  .site-logo img,
  .custom-logo {
    max-height: 42px !important;
    max-width: 150px !important;
    width: auto;
    height: auto;
    object-fit: contain;
  }

  /* Botón hamburguesa */
  .navbar-toggle,
  .menu-toggle {
    margin-left: auto;
    padding: 4px 6px;
    border: 2px solid #fff;
    background: transparent;
  }

  .navbar-toggle .icon-bar {
    background-color: #fff;
    height: 2px;
  }

  /* Contenedor menú */
  #navbar-collapse-1 {
    position: fixed;
    top: 56px;
    left: 0;
    width: 100%;
    background: #c8191e;
    display: none;
  }

  #navbar-collapse-1.utn-open {
    display: block;
  }

  /* Lista */
  .navbar-nav {
    margin: 0;
    padding: 0;
  }

  .navbar-nav > li {
    border-bottom: 1px solid rgba(255,255,255,0.2);
  }

  /* Links principales (COMPACTOS) */
  .navbar-nav > li > a {
    padding: 10px 16px !important;
    font-size: 13px !important;
    font-weight: 600;
    color: #fff !important;
    text-transform: uppercase;
    line-height: 1.2;
  }

  /* Submenú */
  .navbar-nav li.dropdown ul.dropdown-menu {
    position: static;
    background: #b0171c;
    display: none;
  }

  .navbar-nav li.dropdown.open ul.dropdown-menu {
    display: block;
  }

  /* Subitems */
  .navbar-nav li.dropdown ul.dropdown-menu li a {
    padding: 8px 32px !important;
    font-size: 12px !important;
    color: #fff !important;
  }

  /* Flecha UTN */
  .navbar-nav li.dropdown > a::after {
    content: "▾";
    position: absolute;
    right: 16px;
    font-size: 14px;
  }

  .navbar-nav li.dropdown.open > a::after {
    transform: rotate(180deg);
  }
}

/* Empuja el contenido */
#main-content,
.main-page-wrapper {
  margin-top: 56px;
}

.logo-desktop {
  max-height: 60px;
  width: auto;
}

/* Botón hamburguesa */
.navbar-toggle {
  display: flex;
  align-items: center;
  gap: 6px;
  background: none;
  border: none;
  font-size: 22px;
}

/* Logo dentro del botón */
.logo-hamburguesa {
  max-height: 32px;
  width: auto;
}

/* Ocultar logo grande en móvil */
@media (max-width: 991px) {
  .site-logo {
    display: none;
  }
}

/* =========================
   FIX DEFINITIVO MENU MOVIL UTN
   (compacto + sin scroll horizontal)
========================= */
@media (max-width: 991px) {

  /* Eliminar scroll horizontal GLOBAL */
  html, body {
    overflow-x: hidden !important;
  }

  /* Contenedor del menú */
  #navbar-collapse-1 {
    width: 100% !important;
    max-width: 100% !important;
    overflow-x: hidden !important;
    max-height: calc(100vh - 60px);
  }

  /* UL principal */
  .navbar-nav {
    width: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
  }

  /* Items */
  .navbar-nav > li {
    width: 100% !important;
  }

  /* Links PRINCIPALES (más pequeños aún) */
  .navbar-nav > li > a {
    padding: 8px 14px !important;
    font-size: 13px !important;
    line-height: 1.15 !important;
  }

  /* Submenú */
  .navbar-nav li.dropdown ul.dropdown-menu {
    width: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
  }

  .navbar-nav li.dropdown ul.dropdown-menu li a {
    padding: 7px 26px !important;
    font-size: 12.5px !important;
    line-height: 1.15 !important;
  }

  /* Flecha más discreta */
  .navbar-nav li.dropdown > a::after {
    font-size: 12px;
    right: 12px;
  }
}

/* =====================================
   FIX CRÍTICO: SUBMENÚS OCULTOS / SCROLL
   EDUTECH + UTN
   ===================================== */

/* 1. EVITAR SCROLL Y CORTES EN DESKTOP */
@media (min-width: 992px) {

  .navbar-collapse {
    overflow: visible !important;
    max-height: none !important;
    height: auto !important;
  }

  .navbar-nav {
    position: relative;
  }

}

/* 2. SUBMENÚS DEBEN SALIR POR ENCIMA */
@media (min-width: 992px) {

  .navbar-nav > li {
    position: relative;
  }

  .navbar-nav > li > .sub-menu {
    position: absolute;
    top: 100%;
    left: 0;
    display: none;
    background: #b5121b;
    min-width: 260px;
    z-index: 99999;
  }

  .navbar-nav > li:hover > .sub-menu {
    display: block;
  }
}

/* 3. ELIMINAR BARRA LATERAL FANTASMA */
@media (min-width: 992px) {
  body {
    overflow-x: hidden;
  }
}


/* 🔥 MOBILE – DEJAR QUE BOOTSTRAP MANDE */
@media (max-width: 991px) {

    /* menú colapsado */
    .navbar-collapse {
        background-color: #b5121b !important;
    }

    /* submenús visibles en flujo */
    .navbar-nav li ul {
        position: static !important;
        display: block !important;
        background-color: #8e0f15;
    }

    .navbar-nav li a {
        padding: 12px 15px;
    }
}

/* Quitar espacio fantasma */
.main-page-wrapper {
    margin-top: 0 !important;
    padding-top: 0 !important;
}

body {
    padding-top: 0 !important;
}

/* =====================================================
   AJUSTE TAMAÑO MENÚ MÓVIL – EDUTECH
===================================================== */

@media (max-width: 991px) {

    /* Reducir alto general */
    .navbar-nav > li > a {
        padding: 10px 15px !important;
        font-size: 15px;
    }

    /* Submenús CERRADOS por defecto */
    .navbar-nav li ul {
        display: none !important;
        padding-left: 15px;
    }

    /* Mostrar submenú SOLO cuando Bootstrap abre */
    .navbar-nav li.open > ul,
    .navbar-nav li.show > ul {
        display: block !important;
    }

    /* Estilo submenú */
    .navbar-nav li ul li a {
        padding: 8px 15px !important;
        font-size: 14px;
        background-color: #8e0f15;
    }
}

/* =====================================================
   SUBMENÚ MÓVIL CLICKABLE – FIX EDUTECH
===================================================== */

@media (max-width: 991px) {

    /* Indicador de submenú */
    .navbar-nav li.menu-item-has-children > a {
        position: relative;
        padding-right: 40px !important;
    }

    /* Flecha */
    .navbar-nav li.menu-item-has-children > a::after {
        content: "▾";
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 14px;
    }

    /* Submenú cerrado */
    .navbar-nav li ul {
        display: none !important;
    }

    /* Submenú abierto */
    .navbar-nav li.submenu-open > ul {
        display: block !important;
    }
}


/* ======================================
   OCULTAR HAMBURGUESA ORIGINAL EDUTECH
====================================== */

.navbar-toggle {
  display: none !important;
}


@import url('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');

/* 🔥 ELIMINAR CUALQUIER LOGO UTN FORZADO */
.site-logo img,
.custom-logo,
.navbar-brand img {
    background-image: none !important;
    content: none !important;
    display: none !important;
}


/* 🔥 ELIMINAR LOGO SUPERIOR DEL TEMA EDUTECH */
.site-logo,
.site-logo img,
.custom-logo,
.custom-logo-link {
    display: none !important;
    visibility: hidden !important;
    height: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
}

/* 🔥 ELIMINAR LOGO EDUTECH FORZADO */
.logo,
.logo img,
.navbar-brand,
.navbar-brand img,
.site-logo,
.site-logo img {
    display: none !important;
    visibility: hidden !important;
    height: 0 !important;
    width: 0 !important;
}

/* Evita espacios fantasmas */
.main-menu-wrapper {
    padding-left: 0 !important;
}

/* LOGO UTN LIMPIO Y ACCESIBLE */
.utn-logo-wrapper {
    display: flex;
    align-items: center;
    margin-right: 20px;
}

.utn-logo-img {
    max-height: 55px;   /* controla el tamaño */
    width: auto;        /* evita que se estire */
    height: auto;
}

/* LOGO UTN DEFINITIVO */
.utn-logo-wrapper img {
    max-height: 60px;
    width: auto;
    height: auto;
    display: block;
}
/* === FORZAR VISUALIZACIÓN LOGO UTN === */
.utn-logo-wrapper {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    position: relative !important;
    z-index: 99999 !important;
}

.utn-logo-wrapper img {
    display: block !important;
    max-height: 70px !important;
    width: auto !important;
    height: auto !important;
    object-fit: contain !important;
}

/* OCULTAR LOGO ORIGINAL DEL TEMA EDUTECH */
.navbar-brand,
.site-logo,
.logo,
.header-logo,
.main-logo,
img[src*="themes/edutech/images/logo-utn.png"] {
    display: none !important;
}

/* ELIMINAR LOGO NATIVO DEL TEMA EDUTECH */
.logo {
    display: none !important;
}


/* ======== LOGO ======== */
.site-logo img,
.custom-logo img,
.header-logo img {
    max-height: 60px; /* tamaño del logo similar al portal original */
    width: auto;
    display: block;
}

/* Ajustar contenedor del logo */
.site-header .site-logo,
.site-header .custom-logo {
    margin: 0;
    padding: 0;
}



/* ===== HEADER ===== */
.utn-header{
    background:#b00000;
    width:100%;
    position:relative;
    z-index:9999;
}

.utn-container{
    max-width:1200px;
    margin:auto;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 20px;
    height:80px;
}

/* ===== LOGO ===== */
.utn-logo img{
    height:60px;
    width:auto;
}

/* ===== MENÚ DESKTOP ===== */
.utn-nav{
    display:flex;
    gap:25px;
    list-style:none;
    margin:0;
    padding:0;
}

.utn-nav li a{
    color:#fff;
    text-decoration:none;
    font-weight:500;
}

/* ===== HAMBURGUESA ===== */
.utn-toggle{
    display:none;
    font-size:30px;
    background:none;
    border:none;
    color:#fff;
    cursor:pointer;
}

/* ===== MOBILE ===== */
@media (max-width: 768px){

    .utn-toggle{
        display:block;
    }

    .utn-menu{
        position:absolute;
        top:80px;
        left:0;
        width:100%;
        background:#b00000;
        display:none;
        padding:20px 0;
    }

    .utn-menu.active{
        display:block;
    }

    .utn-nav{
        flex-direction:column;
        gap:15px;
        text-align:center;
    }
}

/* =====================================
HEADER UTN COMPACTO REAL (FIX EDUTECH)
===================================== */

/* matar alturas del tema */
.site-header,
.main-menu-wrapper,
.main-menu-wrapper .container,
.navbar{
    padding:0 !important;
    margin:0 !important;
    min-height:0 !important;
    height:auto !important;
}

/* barra */
.utn-header{
    height:65px !important;
    background:#b00000;
}

/* layout */
.utn-container{
    height:65px !important;
    display:flex !important;
    align-items:center !important;
    justify-content:space-between !important;
    padding:0 15px !important;
}

/* logo */
.utn-logo img{
    height:48px !important;
    width:auto;
    display:block;
}

/* menú */
.utn-nav{
    display:flex !important;
    align-items:center !important;
    gap:20px;
    margin:0 !important;
    padding:0 !important;
    list-style:none;
}

/* items */
.utn-nav li{
    margin:0 !important;
    padding:0 !important;
}

/* quitar espacios bootstrap */
.navbar-nav{
    margin:0 !important;
}

/* mobile */
@media(max-width:768px){
    .utn-menu{
        top:65px !important;
    }
}

/* =====================================
FIX SUBMENÚ MOVIL (ELIMINAR BOOTSTRAP)
===================================== */

/* quitar estilo dropdown flotante del tema */
.utn-nav .sub-menu,
.utn-nav .dropdown-menu{
    position:static !important;
    float:none !important;
    width:100% !important;
    background:#a00000 !important;
    box-shadow:none !important;
    border:none !important;
    display:none;
    padding:0;
}

/* items del submenu */
.utn-nav .sub-menu li{
    width:100%;
}

.utn-nav .sub-menu li a{
    display:block;
    padding:10px 25px;
    font-size:14px;
}

/* cuando se abre */
.utn-nav li.open > .sub-menu{
    display:block !important;
}

/* =====================================
UTN SUBMENÚ MÓVIL FIX TOTAL (ANTI-BOOTSTRAP)
===================================== */
   

/* mostrar solo cuando esté abierto */
.utn-nav li.open > ul{
    display:block !important;
}

/* estilo acordeón vertical */
.utn-nav li{
    width:100%;
}

.utn-nav li a{
    display:block;
    width:100%;
    padding:12px 20px;
    color:#fff;
}

/* hijos con sangría */
.utn-nav ul li a{
    padding-left:35px;
    font-size:14px;

}


/* ===== MENÚ DESKTOP UTN – SUBMENÚ HOVER ===== */

.utn-nav,
.utn-nav ul {
  list-style: none;
  margin: 0;
  padding: 0;
}

.utn-nav > li {
  position: relative;
  display: inline-block;
}

.utn-nav li ul.sub-menu {
  display: none;
  position: absolute;
  top: 100%;
  left: 0;
  background: #ffffff;
  min-width: 220px;
  z-index: 9999;
  box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}

.utn-nav li:hover > ul.sub-menu {
  display: block;
}

/* links */
.utn-nav li ul.sub-menu li a {
  display: block;
  padding: 10px 15px;
  color: #000;
  white-space: nowrap;
}

.utn-nav li ul.sub-menu li a:hover {
  background: #b5121b;
  color: #fff;
}

/* ===== FIX DEFINITIVO SUBMENÚ UTN ===== */

/* liberar contenedores */
.utn-header,
.utn-container,
.utn-menu {
  overflow: visible !important;
}

/* estructura base */
.utn-nav {
  list-style: none;
  margin: 0;
  padding: 0;
}

.utn-nav > li {
  position: relative;
  display: inline-block;
}


/* ===== LIMPIAR DROPDOWN EDUTECH ===== */
.utn-nav li.dropdown,
.utn-nav li.dropdown-holder {
  position: relative;
}

.utn-nav li:hover > ul.sub-menu {
  display: block !important;
}

/* =========================
   SUBMENÚ HOVER – UTN REAL
========================= */

.main-menu-wrapper,
.utn-nav {
    overflow: visible !important;
}

.utn-nav li.dropdown {
    position: relative;
}

/* Submenú */
.utn-nav li.dropdown > .sub-menu {
    display: block;
    position: absolute;
    top: 100%;
    left: 0;
    min-width: 240px;
    background: #ffffff;
    opacity: 0;
    visibility: hidden;
    transform: translateY(15px);
    transition: all 0.3s ease;
    z-index: 9999;
}

/* Hover EXACTO como portal UTN */
.utn-nav li.dropdown:hover > .sub-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

/* Links */
.utn-nav .sub-menu li a {
    padding: 12px 16px;
    display: block;
    color: #333;
}

.utn-nav .sub-menu li a:hover {
    background-color: #f2f2f2;
    color: #b71c1c;
}

/* Ícono flecha */
.utn-nav li.dropdown > i.fa-angle-down {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
    color: #ffffff;
    font-size: 14px;
}

.utn-nav li ul {
    display: none; /* submenús ocultos por defecto */
}

.utn-nav li ul.open {
    display: block; /* se muestra cuando tiene la clase open */
}

/* 🔓 Liberar el submenú para que no se encajone */
header,
.site-header,
.header,
.utn-header,
.utn-container,
.utn-menu,
.navbar,
.navbar-collapse {
  overflow: visible !important;
}

/* ======================================
   SUBMENÚ MÓVIL UTN – ESTADO CORRECTO
====================================== */
@media (max-width: 991px) {

  /* anular bootstrap */
  .navbar-nav,
  .navbar-nav ul,
  .dropdown-menu {
    position: static !important;
    float: none !important;
    width: 100% !important;
    background: none !important;
    box-shadow: none !important;
  }

  /* submenú real */
  .utn-nav ul.sub-menu {
    display: none;
    width: 100%;
    background-color: #b5121b;
    margin: 0;
    padding: 0;
  }

  /* abrir solo cuando se hace click */
  .utn-nav li.open > ul.sub-menu,
  .utn-nav li.submenu-open > ul.sub-menu {
    display: block;
  }

  /* items */
  .utn-nav ul.sub-menu li {
    width: 100%;
  }

  .utn-nav ul.sub-menu li a {
    display: block;
    width: 100%;
    padding: 12px 24px;
    color: #fff !important;
    background: transparent !important;
  }
}

/* ==============================
   HEADER COMPACTO – EDUTECH
============================== */
@media (max-width: 991px) {

  .inner-header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 60px;
    background: #b5121b;
    z-index: 10000;
  }

  body.logged-in .inner-header {
    top: 32px;
  }

  body {
    padding-top: 60px;
  }

  body.logged-in {
    padding-top: 92px;
  }

  .inner-header .auto-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 60px;
  }

  .inner-header .logo img {
    max-height: 40px;
  }

  /* =========================
     MENÚ DEBAJO DEL HEADER
  ========================= */
  .navigation {
    position: fixed;
    top: 60px;
    left: 0;
    right: 0;
    height: calc(100vh - 60px);
    background: #b5121b;
    overflow-y: auto;
    z-index: 9999;
  }

  body.logged-in .navigation {
    top: 92px;
    height: calc(100vh - 92px);
  }
}

@media (max-width: 991px) {

  /* HEADER fijo (se queda igual) */
  .inner-header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 60px;
    background: #b5121b;
    z-index: 10000;
  }

  body.logged-in .inner-header {
    top: 32px;
  }

  /* Menú COMO BLOQUE, NO OVERLAY */
  .navigation {
    position: relative !important;
    top: auto !important;
    left: auto !important;
    right: auto !important;
    height: auto !important;
    background: #b5121b;
    z-index: 1;
  }

  /* Que aparezca debajo del header */
  .navigation.active,
  .navigation.open {
    display: block;
    margin-top: 60px;
  }

  body.logged-in .navigation.active,
  body.logged-in .navigation.open {
    margin-top: 92px;
  }

  /* El contenido YA NO queda tapado */
  body {
    padding-top: 60px;
  }

  body.logged-in {
    padding-top: 92px;
  }
}

.visually-hidden {
  position: absolute !important;
  width: 1px;
  height: 1px;
  padding: 0;
  margin: -1px;
  overflow: hidden;
  clip: rect(0, 0, 0, 0);
  white-space: nowrap;
  border: 0;
}

.sr-only {
  position: absolute !important;
  width: 1px;
  height: 1px;
  padding: 0;
  margin: -1px;
  overflow: hidden;
  clip: rect(0, 0, 0, 0);
  white-space: nowrap;
  border: 0;
}

.menu-item-has-children.keyboard-open > .sub-menu {
  opacity: 1 !important;
  visibility: visible !important;
  transform: translateY(0) !important;
}

";s:10:"post_title";s:7:"edutech";s:12:"post_excerpt";s:0:"";s:11:"post_status";s:7:"publish";s:14:"comment_status";s:6:"closed";s:11:"ping_status";s:6:"closed";s:13:"post_password";s:0:"";s:9:"post_name";s:7:"edutech";s:7:"to_ping";s:0:"";s:6:"pinged";s:0:"";s:13:"post_modified";s:19:"2026-02-12 10:22:22";s:17:"post_modified_gmt";s:19:"2026-02-12 15:22:22";s:21:"post_content_filtered";s:0:"";s:11:"post_parent";s:1:"0";s:4:"guid";s:53:"http://localhost/webutn/index.php/2026/01/14/edutech/";s:10:"menu_order";s:1:"0";s:9:"post_type";s:10:"custom_css";s:14:"post_mime_type";s:0:"";s:13:"comment_count";s:1:"0";}}s:8:"col_info";a:23:{i:0;O:8:"stdClass":13:{s:4:"name";s:2:"ID";s:7:"orgname";s:2:"ID";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:20;s:9:"charsetnr";i:63;s:5:"flags";i:49699;s:4:"type";i:8;s:8:"decimals";i:0;}i:1;O:8:"stdClass":13:{s:4:"name";s:11:"post_author";s:7:"orgname";s:11:"post_author";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:20;s:9:"charsetnr";i:63;s:5:"flags";i:49193;s:4:"type";i:8;s:8:"decimals";i:0;}i:2;O:8:"stdClass":13:{s:4:"name";s:9:"post_date";s:7:"orgname";s:9:"post_date";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:19;s:9:"charsetnr";i:63;s:5:"flags";i:16513;s:4:"type";i:12;s:8:"decimals";i:0;}i:3;O:8:"stdClass":13:{s:4:"name";s:13:"post_date_gmt";s:7:"orgname";s:13:"post_date_gmt";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:19;s:9:"charsetnr";i:63;s:5:"flags";i:129;s:4:"type";i:12;s:8:"decimals";i:0;}i:4;O:8:"stdClass":13:{s:4:"name";s:12:"post_content";s:7:"orgname";s:12:"post_content";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:4294967295;s:9:"charsetnr";i:246;s:5:"flags";i:4113;s:4:"type";i:252;s:8:"decimals";i:0;}i:5;O:8:"stdClass":13:{s:4:"name";s:10:"post_title";s:7:"orgname";s:10:"post_title";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:262140;s:9:"charsetnr";i:246;s:5:"flags";i:4113;s:4:"type";i:252;s:8:"decimals";i:0;}i:6;O:8:"stdClass":13:{s:4:"name";s:12:"post_excerpt";s:7:"orgname";s:12:"post_excerpt";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:262140;s:9:"charsetnr";i:246;s:5:"flags";i:4113;s:4:"type";i:252;s:8:"decimals";i:0;}i:7;O:8:"stdClass":13:{s:4:"name";s:11:"post_status";s:7:"orgname";s:11:"post_status";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:80;s:9:"charsetnr";i:246;s:5:"flags";i:16385;s:4:"type";i:253;s:8:"decimals";i:0;}i:8;O:8:"stdClass":13:{s:4:"name";s:14:"comment_status";s:7:"orgname";s:14:"comment_status";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:80;s:9:"charsetnr";i:246;s:5:"flags";i:1;s:4:"type";i:253;s:8:"decimals";i:0;}i:9;O:8:"stdClass":13:{s:4:"name";s:11:"ping_status";s:7:"orgname";s:11:"ping_status";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:80;s:9:"charsetnr";i:246;s:5:"flags";i:1;s:4:"type";i:253;s:8:"decimals";i:0;}i:10;O:8:"stdClass":13:{s:4:"name";s:13:"post_password";s:7:"orgname";s:13:"post_password";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:1020;s:9:"charsetnr";i:246;s:5:"flags";i:1;s:4:"type";i:253;s:8:"decimals";i:0;}i:11;O:8:"stdClass":13:{s:4:"name";s:9:"post_name";s:7:"orgname";s:9:"post_name";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:800;s:9:"charsetnr";i:246;s:5:"flags";i:16393;s:4:"type";i:253;s:8:"decimals";i:0;}i:12;O:8:"stdClass":13:{s:4:"name";s:7:"to_ping";s:7:"orgname";s:7:"to_ping";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:262140;s:9:"charsetnr";i:246;s:5:"flags";i:4113;s:4:"type";i:252;s:8:"decimals";i:0;}i:13;O:8:"stdClass":13:{s:4:"name";s:6:"pinged";s:7:"orgname";s:6:"pinged";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:262140;s:9:"charsetnr";i:246;s:5:"flags";i:4113;s:4:"type";i:252;s:8:"decimals";i:0;}i:14;O:8:"stdClass":13:{s:4:"name";s:13:"post_modified";s:7:"orgname";s:13:"post_modified";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:19;s:9:"charsetnr";i:63;s:5:"flags";i:129;s:4:"type";i:12;s:8:"decimals";i:0;}i:15;O:8:"stdClass":13:{s:4:"name";s:17:"post_modified_gmt";s:7:"orgname";s:17:"post_modified_gmt";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:19;s:9:"charsetnr";i:63;s:5:"flags";i:129;s:4:"type";i:12;s:8:"decimals";i:0;}i:16;O:8:"stdClass":13:{s:4:"name";s:21:"post_content_filtered";s:7:"orgname";s:21:"post_content_filtered";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:4294967295;s:9:"charsetnr";i:246;s:5:"flags";i:4113;s:4:"type";i:252;s:8:"decimals";i:0;}i:17;O:8:"stdClass":13:{s:4:"name";s:11:"post_parent";s:7:"orgname";s:11:"post_parent";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:20;s:9:"charsetnr";i:63;s:5:"flags";i:49193;s:4:"type";i:8;s:8:"decimals";i:0;}i:18;O:8:"stdClass":13:{s:4:"name";s:4:"guid";s:7:"orgname";s:4:"guid";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:1020;s:9:"charsetnr";i:246;s:5:"flags";i:1;s:4:"type";i:253;s:8:"decimals";i:0;}i:19;O:8:"stdClass":13:{s:4:"name";s:10:"menu_order";s:7:"orgname";s:10:"menu_order";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:11;s:9:"charsetnr";i:63;s:5:"flags";i:32769;s:4:"type";i:3;s:8:"decimals";i:0;}i:20;O:8:"stdClass":13:{s:4:"name";s:9:"post_type";s:7:"orgname";s:9:"post_type";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:80;s:9:"charsetnr";i:246;s:5:"flags";i:16393;s:4:"type";i:253;s:8:"decimals";i:0;}i:21;O:8:"stdClass":13:{s:4:"name";s:14:"post_mime_type";s:7:"orgname";s:14:"post_mime_type";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:400;s:9:"charsetnr";i:246;s:5:"flags";i:1;s:4:"type";i:253;s:8:"decimals";i:0;}i:22;O:8:"stdClass":13:{s:4:"name";s:13:"comment_count";s:7:"orgname";s:13:"comment_count";s:5:"table";s:8:"wp_posts";s:8:"orgtable";s:8:"wp_posts";s:3:"def";s:0:"";s:2:"db";s:12:"webutn_nuevo";s:7:"catalog";s:3:"def";s:10:"max_length";i:0;s:6:"length";i:20;s:9:"charsetnr";i:63;s:5:"flags";i:32769;s:4:"type";i:8;s:8:"decimals";i:0;}}s:8:"num_rows";i:1;s:10:"return_val";i:1;}