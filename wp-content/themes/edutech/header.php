<?php
$options = _WSH()->option();
edutech_bunch_global_variable();

/* Ruta segura del logo */
$logo_url = get_template_directory_uri() . '/images/logo-utn.png';

/* Favicon */
$icon_href = (edutech_set($options, 'site_favicon')) 
    ? edutech_set($options, 'site_favicon') 
    : get_template_directory_uri() . '/images/favicon.png';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php if (!function_exists('has_site_icon') || !has_site_icon()): ?>
        <link rel="shortcut icon" href="<?php echo esc_url($icon_href); ?>">
    <?php endif; ?>

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php if (function_exists('wp_body_open')) { wp_body_open(); } ?>

<!-- Skip link WCAG 2.4.1 -->
<a href="#main-content" class="skip-link screen-reader-text">
    Saltar al contenido principal
</a>

<div class="main-page-wrapper">

<header class="inner-header" role="banner">

<?php if (
    edutech_set($options, 'address') || 
    edutech_set($options, 'email') || 
    edutech_set($options, 'phone')
): ?>
<div class="top-header">
    <div class="container">
        <ul aria-label="Información de contacto">
            <?php if (edutech_set($options, 'address')): ?>
                <li><?php echo wp_kses_post(edutech_set($options, 'address')); ?></li>
            <?php endif; ?>

            <?php if (edutech_set($options, 'email')): ?>
                <li>
                    <a href="mailto:<?php echo sanitize_email(edutech_set($options, 'email')); ?>">
                        <?php echo sanitize_email(edutech_set($options, 'email')); ?>
                    </a>
                </li>
            <?php endif; ?>

            <?php if (edutech_set($options, 'phone')): ?>
                <li>
                    <a href="tel:<?php echo esc_attr(edutech_set($options, 'phone')); ?>">
                        <?php echo esc_html(edutech_set($options, 'phone')); ?>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</div>
<?php endif; ?>

<nav class="main-menu-wrapper" role="navigation" aria-label="Menú principal">
    <div class="container">

        <!-- LOGO CORREGIDO -->
        <div class="logo">
            <a href="<?php echo esc_url(home_url('/')); ?>">
                <img 
                    src="<?php echo esc_url($logo_url); ?>"
                    alt="Universidad Técnica del Norte"
                    width="220"
                    height="70"
                    loading="eager"
                >
            </a>
        </div>

        <button 
            class="navbar-toggle"
            aria-controls="navbar-collapse-1"
            aria-expanded="false"
            aria-label="Abrir menú de navegación">
            ☰
        </button>

        <?php
        wp_nav_menu(array(
            'theme_location' => 'main_menu',
            'menu_class'     => 'nav navbar-nav',
            'container'      => 'div',
            'container_id'   => 'navbar-collapse-1',
            'container_class'=> 'navbar-collapse',
            'fallback_cb'    => false,
            'walker'         => new Bunch_Bootstrap_walker()
        ));
        ?>

    </div>
</nav>

</header>

<main id="main-content" role="main">
