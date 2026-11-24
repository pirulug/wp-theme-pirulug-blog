<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo("charset"); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php if (is_single() || is_page()) : ?>
    <meta name="description" content="<?php echo esc_attr(wp_strip_all_tags(get_the_excerpt())); ?>">
  <?php else : ?>
    <meta name="description" content="<?php bloginfo("description"); ?>">
  <?php endif; ?>
  
  <script>
    window.pirulugDefaultTheme = "<?php echo esc_js(get_theme_mod("pirulug_default_theme_mode", "auto")); ?>";
    (function() {
      function getCookie(name) {
        const nameEQ = name + "=";
        const ca = document.cookie.split(";");
        for (let i = 0; i < ca.length; i++) {
          let c = ca[i];
          while (c.charAt(0) === " ") {
            c = c.substring(1, c.length);
          }
          if (c.indexOf(nameEQ) === 0) {
            return c.substring(nameEQ.length, c.length);
          }
        }
        return null;
      }
      let theme = getCookie("pr_theme");
      if (theme !== "dark" && theme !== "light") {
        if (window.pirulugDefaultTheme === "dark" || window.pirulugDefaultTheme === "light") {
          theme = window.pirulugDefaultTheme;
        } else {
          theme = window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
        }
      }
      document.documentElement.setAttribute("data-theme", theme);
    })();
  </script>

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

  <!-- BARRA SUPERIOR DE INFORMACION -->
  <?php if (get_theme_mod("pirulug_show_top_bar", true)) : ?>
  <div class="pr-top-stats-bar">
    <div>
      <?php if (get_theme_mod("pirulug_show_post_count", true)) : ?>
        <span>Articulos publicados: <strong><?php echo esc_html(number_format_i18n(wp_count_posts()->publish)); ?></strong></span>
      <?php endif; ?>
      <?php if (get_theme_mod("pirulug_show_daily_visits", true)) : ?>
        <span>Visitas hoy: <strong><?php echo esc_html(number_format_i18n(pirulug_get_daily_visits())); ?></strong></span>
      <?php endif; ?>
    </div>
    <div class="pr-top-stats-bar-links">
      <a href="<?php echo esc_url(home_url("/")); ?>" style="color: var(--pr-primary); font-weight: bold; text-decoration: none;">← Volver a Portada</a>
      <?php if (get_theme_mod("pirulug_show_theme_toggle", true)) : ?>
      <button type="button" id="pr-theme-toggle" class="pr-theme-toggle-btn" onclick="toggleTheme()" aria-label="Cambiar tema">
        <span>Modo Oscuro</span>
      </button>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- CABECERA PRINCIPAL -->
  <header class="pr-header">
    <div class="pr-header-container">
      <div class="pr-logo-area">
        <?php if (has_custom_logo()) : ?>
          <div class="pr-custom-logo"><?php the_custom_logo(); ?></div>
        <?php endif; ?>
        <a href="<?php echo esc_url(home_url("/")); ?>" style="text-decoration: none; display: flex; align-items: center; gap: 12px;">
          <?php if (!has_custom_logo() && get_theme_mod("pirulug_show_logo_box", true)) : ?>
          <div class="pr-logo-box">
            <?php
            $site_name = get_bloginfo("name");
            $words = explode(" ", $site_name);
            if (count($words) >= 2) {
              $part1 = strtoupper(substr($words[0], 0, 2));
              $part2 = $words[1];
            } else {
              $part1 = strtoupper(substr($site_name, 0, 2));
              $part2 = substr($site_name, 2);
            }
            ?>
            <span class="pr-title-os"><?php echo esc_html($part1); ?></span>
            <span class="pr-title-watch"><?php echo esc_html($part2); ?></span>
          </div>
          <?php endif; ?>
          <div class="pr-logo-text">
            <?php if (is_front_page() || is_home()) : ?>
              <h1 class="pr-site-title"><?php bloginfo("name"); ?></h1>
            <?php else : ?>
              <span class="pr-site-title"><?php bloginfo("name"); ?></span>
            <?php endif; ?>
            <p><?php bloginfo("description"); ?></p>
          </div>
        </a>
      </div>

      <?php if (get_theme_mod("pirulug_show_header_search", true)) : ?>
      <div class="pr-quick-search">
        <form role="search" method="get" action="<?php echo esc_url(home_url("/")); ?>" style="display: flex; gap: 5px; width: 100%;">
          <input type="text" placeholder="Buscar..." name="s" id="pr-header-search" value="<?php echo get_search_query(); ?>">
          <button type="submit">Buscar</button>
        </form>
      </div>
      <?php endif; ?>
    </div>
  </header>

  <!-- MENU DE NAVEGACION -->
  <nav class="pr-nav">
    <div class="pr-nav-container">
      <?php
      if (has_nav_menu("primary")) {
        wp_nav_menu(array(
          "theme_location" => "primary",
          "container"      => false,
          "items_wrap"     => '<ul class="pr-menu">%3$s</ul>',
          "depth"          => 1
        ));
      } else {
        echo "<ul class=\"pr-menu\">";
        $active_class = is_front_page() ? "class=\"current-menu-item\"" : "";
        echo "<li " . $active_class . "><a href=\"" . esc_url(home_url("/")) . "\">Portada</a></li>";
        wp_list_pages(array(
          "title_li" => "",
          "depth"    => 1
        ));
        echo "</ul>";
      }
      ?>
    </div>
  </nav>

  <!-- BARRA DE NOTIFICACIONES DINAMICAS -->
  <div class="pr-notification-bar" id="pr-notif-bar">
    <div class="pr-notification-content">
      <span class="pr-notification-text" id="pr-notif-text">Aviso del sistema de notificaciones de Pirulug Tech.</span>
      <button class="pr-notification-close" onclick="closeNotification()">×</button>
    </div>
  </div>
