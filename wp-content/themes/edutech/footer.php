<footer id="footer" role="contentinfo">
  <div class="footer-container">

    <!-- COLUMNA 1: INSTITUCIONAL -->
    <section class="footer-col">
      <h2>Universidad Técnica del Norte</h2>

      <p>
        Todos los contenidos digitales del portal web se prohíbe su reproducción total,
        parcial y traducción a cualquier idioma sin autorización escrita por su titular.
      </p>

      <?php
      wp_nav_menu(array(
        'theme_location' => 'footer_institucional',
        'container'      => 'nav',
        'menu_class'     => 'footer-links',
        'fallback_cb'    => false,
      ));
      ?>

      <!-- Redes sociales -->
      <ul class="social-icons">
        <li>
          <a href="https://www.facebook.com/utn.ec" target="_blank" rel="noopener"
             aria-label="Facebook de la Universidad Técnica del Norte">
            <span class="visually-hidden">Facebook</span>
          </a>
        </li>

        <li>
          <a href="https://twitter.com/utn_ec" target="_blank" rel="noopener"
             aria-label="Twitter de la Universidad Técnica del Norte">
            <span class="visually-hidden">Twitter</span>
          </a>
        </li>

        <li>
          <a href="https://www.youtube.com/@UTNoficial" target="_blank" rel="noopener"
             aria-label="YouTube de la Universidad Técnica del Norte">
            <span class="visually-hidden">YouTube</span>
          </a>
        </li>

        <li>
          <a href="https://www.instagram.com/utn.ec" target="_blank" rel="noopener"
             aria-label="Instagram de la Universidad Técnica del Norte">
            <span class="visually-hidden">Instagram</span>
          </a>
        </li>
      </ul>
    </section>

    <!-- COLUMNA 2: CONTACTO -->
    <section class="footer-col">
      <h2>Contáctanos</h2>

      <address>
        <p>
          <strong>Correo electrónico:</strong><br>
          <a href="mailto:info@utn.edu.ec">info@utn.edu.ec</a>
        </p>

        <p>
          <strong>Teléfono:</strong><br>
          <a href="tel:+59362997800">+593 06 299 7800</a>
        </p>

        <p>
          <strong>Dirección:</strong><br>
          Av. 17 de Julio 5-21 y Gral. José María Córdova<br>
          Sector El Olivo
        </p>
      </address>
    </section>

    <!-- COLUMNA 3: ACCESOS DIRECTOS -->
    <nav class="footer-col" aria-label="Accesos directos">
      <h2>Accesos directos</h2>

      <?php
      wp_nav_menu(array(
        'theme_location' => 'footer_accesos',
        'container'      => 'nav',
        'menu_class'     => '',
        'fallback_cb'    => false,
      ));
      ?>
    </nav>

    <!-- COLUMNA 4: BOLETÍN -->
    <section class="footer-col">
      <h2>Boletín informativo</h2>

      <?php
      $args = array(
        'posts_per_page' => 3,
        'post_status'    => 'publish'
      );

      $boletin = new WP_Query($args);

      if ($boletin->have_posts()) :
        while ($boletin->have_posts()) : $boletin->the_post();
      ?>
        <article class="footer-post">
          <time datetime="<?php echo get_the_date('Y-m-d'); ?>">
            <?php echo get_the_date('d M'); ?>
          </time>

          <h3>
            <a href="<?php the_permalink(); ?>">
              <?php the_title(); ?>
            </a>
          </h3>
        </article>
      <?php
        endwhile;
        wp_reset_postdata();
      endif;
      ?>
    </section>

  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
