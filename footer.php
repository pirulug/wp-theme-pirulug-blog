<!-- PIE DE PAGINA -->
<footer class="pr-footer">
  <div class="pr-footer-container">
    <div class="pr-footer-section pr-footer-section-about">
      <h4>Acerca de mi</h4>
      <p>
        <?php echo esc_html(get_theme_mod("pirulug_footer_about_text", "Hola, soy Pirulug, creador de " . get_bloginfo("name") . ". Apasionado del desarrollo web, el software libre y la tecnologia vintage. Sigueme en mis redes sociales:")); ?>
      </p>
      <ul style="list-style-type: none; padding: 0; margin: 0; display: flex; gap: 10px; flex-wrap: wrap;">
        <?php
        $github_url = get_theme_mod("pirulug_footer_github", "https://github.com/pirulug");
        $twitter_url = get_theme_mod("pirulug_footer_twitter", "https://twitter.com/pirulug");
        $linkedin_url = get_theme_mod("pirulug_footer_linkedin", "https://linkedin.com/in/pirulug");

        if ($github_url) {
          echo "<li><a href=\"" . esc_url($github_url) . "\" target=\"_blank\" style=\"color: var(--pr-primary); font-weight: bold;\">GitHub</a></li>";
        }
        if ($twitter_url) {
          echo "<li><a href=\"" . esc_url($twitter_url) . "\" target=\"_blank\" style=\"color: var(--pr-primary); font-weight: bold;\">Twitter</a></li>";
        }
        if ($linkedin_url) {
          echo "<li><a href=\"" . esc_url($linkedin_url) . "\" target=\"_blank\" style=\"color: var(--pr-primary); font-weight: bold;\">LinkedIn</a></li>";
        }
        ?>
      </ul>
    </div>

    <div class="pr-footer-section pr-footer-section-topics">
      <h4>Temas Relacionados</h4>
      <ul>
        <?php
        $number = get_theme_mod("pirulug_footer_categories_number", 5);
        $categories = get_categories(array("number" => $number));
        foreach ($categories as $category) {
          echo "<li><a href=\"" . esc_url(get_category_link($category->term_id)) . "\">" . esc_html($category->name) . "</a></li>";
        }
        ?>
      </ul>
    </div>

    <div class="pr-footer-section pr-footer-section-license">
      <h4>Paginas Legales</h4>
      <ul>
        <?php
        $privacy_url = get_privacy_policy_url();
        if ($privacy_url) {
          echo "<li><a href=\"" . esc_url($privacy_url) . "\">Politica de Privacidad</a></li>";
        }

        $page_1 = get_theme_mod("pirulug_footer_legal_page_1");
        if ($page_1) {
          echo "<li><a href=\"" . esc_url(get_permalink($page_1)) . "\">" . esc_html(get_the_title($page_1)) . "</a></li>";
        } else {
          if (is_customize_preview()) {
            echo "<li><a href=\"#\" style=\"color: #64748b;\">[Seleccionar Aviso Legal]</a></li>";
          }
        }

        $page_2 = get_theme_mod("pirulug_footer_legal_page_2");
        if ($page_2) {
          echo "<li><a href=\"" . esc_url(get_permalink($page_2)) . "\">" . esc_html(get_the_title($page_2)) . "</a></li>";
        } else {
          if (is_customize_preview()) {
            echo "<li><a href=\"#\" style=\"color: #64748b;\">[Seleccionar Terminos]</a></li>";
          }
        }
        ?>
      </ul>
    </div>
  </div>
  <div class="pr-footer-bottom">
    <span>
      <?php
      $copyright = get_theme_mod("pirulug_footer_copyright_text", "© {year} {sitename} - WordPress Theme Retro Clasico.");
      $copyright = str_replace("{year}", date("Y"), $copyright);
      $copyright = str_replace("{sitename}", get_bloginfo("name"), $copyright);
      echo esc_html($copyright);
      ?>
      | Tema por <a href="https://github.com/pirulug/wp-theme-pirulug-blog" target="_blank" rel="noopener noreferrer">Pirulug</a> | v<?php echo esc_html(PIRULUG_THEME_VERSION); ?>
    </span>
  </div>
</footer>

<?php wp_footer(); ?>
</body>

</html>