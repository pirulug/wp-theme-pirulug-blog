<?php
/**
 * Pirulug Theme Functions and Definitions
 */

define("PIRULUG_THEME_VERSION", "2026-11-02");

function pirulug_theme_setup() {
  // Soporte para titulos dinamicos gestionados por WordPress
  add_theme_support("title-tag");

  // Soporte para imagenes destacadas (thumbnails)
  add_theme_support("post-thumbnails");

  // Soporte para refresco selectivo de widgets y personalizaciones (iconos de lapiz)
  add_theme_support("customize-selective-refresh-widgets");

  // Registro de menu de navegacion principal
  register_nav_menus(array(
    "primary" => __("Menu Principal", "pirulug"),
  ));
}
add_action("after_setup_theme", "pirulug_theme_setup");

function pirulug_theme_scripts() {
  $theme_dir = get_template_directory();
  $theme_uri = get_template_directory_uri();

  // Cargar la hoja de estilos principal
  wp_enqueue_style("pirulug-theme-style", $theme_uri . "/css/style.css", array(), filemtime($theme_dir . "/css/style.css"));

  // Cargar la hoja de estilos para widgets
  wp_enqueue_style("pirulug-widgets-style", $theme_uri . "/css/widgets.css", array("pirulug-theme-style"), filemtime($theme_dir . "/css/widgets.css"));

  // Cargar la hoja de estilos para el contenido de los posts
  wp_enqueue_style("pirulug-wp-post-style", $theme_uri . "/css/wp.css", array("pirulug-theme-style"), filemtime($theme_dir . "/css/wp.css"));

  // Cargar el script js interactivo al final de la pagina
  wp_enqueue_script("pirulug-theme-script", $theme_uri . "/js/script.js", array(), filemtime($theme_dir . "/js/script.js"), true);
}
add_action("wp_enqueue_scripts", "pirulug_theme_scripts");

function pirulug_widgets_init() {
  register_sidebar(array(
    "name"          => __("Sidebar Derecho", "pirulug"),
    "id"            => "sidebar-right",
    "description"   => __("Agrega widgets aqui para mostrarlos en la columna derecha de la pagina principal.", "pirulug"),
    "before_widget" => "<div id=\"%1\$s\" class=\"widget pr-panel %2\$s\">",
    "after_widget"  => "</div>",
    "before_title"  => "<div class=\"pr-panel-header\"><span>",
    "after_title"   => "</span></div>",
  ));
}
add_action("widgets_init", "pirulug_widgets_init");

function pirulug_dynamic_sidebar_params($params) {
  if ($params[0]["id"] !== "sidebar-right") {
    return $params;
  }

  global $wp_registered_widgets;
  $widget_id = $params[0]["widget_id"];
  $widget_obj = $wp_registered_widgets[$widget_id];
  $widget_num = $widget_obj["params"][0]["number"];

  $has_title = false;
  if (isset($widget_obj["callback"][0]) && is_object($widget_obj["callback"][0]) && isset($widget_obj["callback"][0]->option_name)) {
    $option_name = $widget_obj["callback"][0]->option_name;
    $widget_opt = get_option($option_name);
    if (isset($widget_opt[$widget_num]["title"]) && !empty($widget_opt[$widget_num]["title"])) {
      $has_title = true;
    }
  }

  $widget_class = isset($params[0]["widget_class"]) ? $params[0]["widget_class"] : "";

  if ($has_title) {
    $params[0]["before_widget"] = "<div id=\"" . esc_attr($widget_id) . "\" class=\"widget pr-panel " . esc_attr($widget_class) . "\">";
    $params[0]["before_title"] = "<div class=\"pr-panel-header\"><span>";
    $params[0]["after_title"] = "</span></div><div class=\"pr-panel-body\">";
    $params[0]["after_widget"] = "</div></div>";
  } else {
    $params[0]["before_widget"] = "<div id=\"" . esc_attr($widget_id) . "\" class=\"widget pr-panel " . esc_attr($widget_class) . "\"><div class=\"pr-panel-body\">";
    $params[0]["after_widget"] = "</div></div>";
  }

  return $params;
}
add_filter("dynamic_sidebar_params", "pirulug_dynamic_sidebar_params");

function pirulug_customize_register($wp_customize) {
  // Seccion: Acerca de mi
  $wp_customize->add_section("pirulug_footer_about_section", array(
    "title"       => __("Pie de Pagina - Acerca de mi", "pirulug"),
    "priority"    => 30,
    "description" => __("Personaliza el texto de biografia y enlaces sociales del pie de pagina.", "pirulug"),
  ));

  // Seccion: Temas Relacionados
  $wp_customize->add_section("pirulug_footer_topics_section", array(
    "title"       => __("Pie de Pagina - Temas Relacionados", "pirulug"),
    "priority"    => 31,
    "description" => __("Personaliza la columna de temas relacionados del pie de pagina.", "pirulug"),
  ));

  // Seccion: Soporte y Licencias
  $wp_customize->add_section("pirulug_footer_license_section", array(
    "title"       => __("Pie de Pagina - Paginas Legales", "pirulug"),
    "priority"    => 32,
    "description" => __("Personaliza las paginas legales del pie de pagina.", "pirulug"),
  ));

  // Seccion: Copyright
  $wp_customize->add_section("pirulug_footer_copyright_section", array(
    "title"       => __("Pie de Pagina - Copyright", "pirulug"),
    "priority"    => 33,
    "description" => __("Personaliza el texto de derechos de autor en la parte inferior del pie de pagina. Puedes usar %year% para el año actual y %sitename% para el nombre del sitio.", "pirulug"),
  ));

  // Setting & Control: Acerca de mi - Descripcion
  $wp_customize->add_setting("pirulug_footer_about_text", array(
    "default"           => "Hola, soy Pirulug, creador de " . get_bloginfo("name") . ". Apasionado del desarrollo web, el software libre y la tecnologia vintage. Sigueme en mis redes sociales:",
    "sanitize_callback" => "sanitize_textarea_field",
    "transport"         => "postMessage",
  ));
  $wp_customize->add_control("pirulug_footer_about_text", array(
    "label"   => __("Acerca de mi - Descripcion", "pirulug"),
    "section" => "pirulug_footer_about_section",
    "type"    => "textarea",
  ));

  // Setting & Control: GitHub URL
  $wp_customize->add_setting("pirulug_footer_github", array(
    "default"           => "https://github.com/pirulug",
    "sanitize_callback" => "esc_url_raw",
    "transport"         => "postMessage",
  ));
  $wp_customize->add_control("pirulug_footer_github", array(
    "label"   => __("Enlace GitHub", "pirulug"),
    "section" => "pirulug_footer_about_section",
    "type"    => "url",
  ));

  // Setting & Control: Twitter URL
  $wp_customize->add_setting("pirulug_footer_twitter", array(
    "default"           => "https://twitter.com/pirulug",
    "sanitize_callback" => "esc_url_raw",
    "transport"         => "postMessage",
  ));
  $wp_customize->add_control("pirulug_footer_twitter", array(
    "label"   => __("Enlace Twitter", "pirulug"),
    "section" => "pirulug_footer_about_section",
    "type"    => "url",
  ));

  // Setting & Control: LinkedIn URL
  $wp_customize->add_setting("pirulug_footer_linkedin", array(
    "default"           => "https://linkedin.com/in/pirulug",
    "sanitize_callback" => "esc_url_raw",
    "transport"         => "postMessage",
  ));
  $wp_customize->add_control("pirulug_footer_linkedin", array(
    "label"   => __("Enlace LinkedIn", "pirulug"),
    "section" => "pirulug_footer_about_section",
    "type"    => "url",
  ));

  // Setting & Control: Aviso Legal Page Selection
  $wp_customize->add_setting("pirulug_footer_legal_page_1", array(
    "default"           => 0,
    "sanitize_callback" => "absint",
    "transport"         => "postMessage",
  ));
  $wp_customize->add_control("pirulug_footer_legal_page_1", array(
    "label"   => __("Seleccionar Pagina de Aviso Legal", "pirulug"),
    "section" => "pirulug_footer_license_section",
    "type"    => "dropdown-pages",
  ));

  // Setting & Control: Terminos y Condiciones Page Selection
  $wp_customize->add_setting("pirulug_footer_legal_page_2", array(
    "default"           => 0,
    "sanitize_callback" => "absint",
    "transport"         => "postMessage",
  ));
  $wp_customize->add_control("pirulug_footer_legal_page_2", array(
    "label"   => __("Seleccionar Pagina de Terminos", "pirulug"),
    "section" => "pirulug_footer_license_section",
    "type"    => "dropdown-pages",
  ));

  // Setting & Control: Temas Relacionados - Numero de categorias
  $wp_customize->add_setting("pirulug_footer_categories_number", array(
    "default"           => 5,
    "sanitize_callback" => "absint",
    "transport"         => "postMessage",
  ));
  $wp_customize->add_control("pirulug_footer_categories_number", array(
    "label"   => __("Numero de Temas Relacionados", "pirulug"),
    "section" => "pirulug_footer_topics_section",
    "type"    => "number",
    "input_attrs" => array(
      "min"  => 1,
      "max"  => 10,
      "step" => 1,
    ),
  ));

  // Setting & Control: Copyright Text
  $wp_customize->add_setting("pirulug_footer_copyright_text", array(
    "default"           => "© {year} {sitename} - WordPress Theme Retro Clasico.",
    "sanitize_callback" => "sanitize_text_field",
    "transport"         => "postMessage",
  ));
  $wp_customize->add_control("pirulug_footer_copyright_text", array(
    "label"   => __("Texto de Copyright", "pirulug"),
    "section" => "pirulug_footer_copyright_section",
    "type"    => "text",
  ));

  // Refresco selectivo (tres iconos de lapiz principales: uno por columna del footer)
  if (isset($wp_customize->selective_refresh)) {
    // 1. Columna: Acerca de mi
    $wp_customize->selective_refresh->add_partial("pirulug_footer_about_section", array(
      "selector"            => ".pr-footer-section-about",
      "settings"            => array("pirulug_footer_about_text", "pirulug_footer_github", "pirulug_footer_twitter", "pirulug_footer_linkedin"),
      "container_inclusive" => true,
      "render_callback"     => function() {
        $about_text = get_theme_mod("pirulug_footer_about_text", "Hola, soy Pirulug, creador de " . get_bloginfo("name") . ". Apasionado del desarrollo web, el software libre y la tecnologia vintage. Sigueme en mis redes sociales:");
        $github_url = get_theme_mod("pirulug_footer_github", "https://github.com/pirulug");
        $twitter_url = get_theme_mod("pirulug_footer_twitter", "https://twitter.com/pirulug");
        $linkedin_url = get_theme_mod("pirulug_footer_linkedin", "https://linkedin.com/in/pirulug");

        $output = "<div class=\"pr-footer-section pr-footer-section-about\">";
        $output .= "<h4>Acerca de mi</h4>";
        $output .= "<p style=\"margin-top: 0; color: #94a3b8; line-height: 1.6; margin-bottom: 10px;\">" . esc_html($about_text) . "</p>";
        $output .= "<ul style=\"list-style-type: none; padding: 0; margin: 0; display: flex; gap: 10px; flex-wrap: wrap;\">";
        if ($github_url) {
          $output .= "<li><a href=\"" . esc_url($github_url) . "\" target=\"_blank\" style=\"color: var(--pr-primary); font-weight: bold;\">GitHub</a></li>";
        }
        if ($twitter_url) {
          $output .= "<li><a href=\"" . esc_url($twitter_url) . "\" target=\"_blank\" style=\"color: var(--pr-primary); font-weight: bold;\">Twitter</a></li>";
        }
        if ($linkedin_url) {
          $output .= "<li><a href=\"" . esc_url($linkedin_url) . "\" target=\"_blank\" style=\"color: var(--pr-primary); font-weight: bold;\">LinkedIn</a></li>";
        }
        $output .= "</ul>";
        $output .= "</div>";
        return $output;
      },
    ));

    // 2. Columna: Temas Relacionados
    $wp_customize->selective_refresh->add_partial("pirulug_footer_topics_section", array(
      "selector"            => ".pr-footer-section-topics",
      "settings"            => array("pirulug_footer_categories_number"),
      "container_inclusive" => true,
      "render_callback"     => function() {
        $number = get_theme_mod("pirulug_footer_categories_number", 5);
        $categories = get_categories(array("number" => $number));

        $output = "<div class=\"pr-footer-section pr-footer-section-topics\">";
        $output .= "<h4>Temas Relacionados</h4>";
        $output .= "<ul>";
        foreach ($categories as $category) {
          $output .= "<li><a href=\"" . esc_url(get_category_link($category->term_id)) . "\">" . esc_html($category->name) . "</a></li>";
        }
        $output .= "</ul>";
        $output .= "</div>";
        return $output;
      },
    ));

    // 3. Columna: Paginas Legales (Soporte y Licencias)
    $wp_customize->selective_refresh->add_partial("pirulug_footer_license_section", array(
      "selector"            => ".pr-footer-section-license",
      "settings"            => array("pirulug_footer_legal_page_1", "pirulug_footer_legal_page_2"),
      "container_inclusive" => true,
      "render_callback"     => function() {
        $privacy_url = get_privacy_policy_url();
        $page_1 = get_theme_mod("pirulug_footer_legal_page_1");
        $page_2 = get_theme_mod("pirulug_footer_legal_page_2");
        
        $output = "<div class=\"pr-footer-section pr-footer-section-license\">";
        $output .= "<h4>Paginas Legales</h4>";
        $output .= "<ul>";
        if ($privacy_url) {
          $output .= "<li><a href=\"" . esc_url($privacy_url) . "\">Politica de Privacidad</a></li>";
        }
        if ($page_1) {
          $output .= "<li><a href=\"" . esc_url(get_permalink($page_1)) . "\">" . esc_html(get_the_title($page_1)) . "</a></li>";
        } else {
          if (is_customize_preview()) {
            $output .= "<li><a href=\"#\" style=\"color: #64748b;\">[Seleccionar Aviso Legal]</a></li>";
          }
        }
        if ($page_2) {
          $output .= "<li><a href=\"" . esc_url(get_permalink($page_2)) . "\">" . esc_html(get_the_title($page_2)) . "</a></li>";
        } else {
          if (is_customize_preview()) {
            $output .= "<li><a href=\"#\" style=\"color: #64748b;\">[Seleccionar Terminos]</a></li>";
          }
        }
        $output .= "</ul>";
        $output .= "</div>";
        return $output;
      },
    ));

    // 4. Seccion: Copyright
    $wp_customize->selective_refresh->add_partial("pirulug_footer_copyright_partial", array(
      "selector"            => ".pr-footer-bottom",
      "settings"            => array("pirulug_footer_copyright_text"),
      "container_inclusive" => true,
      "render_callback"     => function() {
        $text = get_theme_mod("pirulug_footer_copyright_text", "© {year} {sitename} - WordPress Theme Retro Clasico.");
        $text = str_replace("{year}", date("Y"), $text);
        $text = str_replace("{sitename}", get_bloginfo("name"), $text);
        return "<div class=\"pr-footer-bottom\"><span>" . esc_html($text) . " | Tema por <a href=\"https://github.com/pirulug/wp-theme-pirulug-blog\" target=\"_blank\" rel=\"noopener noreferrer\">Pirulug</a> | v" . esc_html(PIRULUG_THEME_VERSION) . "</span></div>";
      },
    ));
  }
}
add_action("customize_register", "pirulug_customize_register");

/**
 * Contador de visitas diarias (Visitas hoy)
 */
function pirulug_is_bot_request() {
  if (empty($_SERVER["HTTP_USER_AGENT"])) {
    return true;
  }
  $ua = strtolower($_SERVER["HTTP_USER_AGENT"]);
  $bots = array("bot", "crawl", "spider", "slurp", "mediapartners", "facebookexternalhit", "whatsapp", "preview", "curl", "wget");
  foreach ($bots as $bot) {
    if (strpos($ua, $bot) !== false) {
      return true;
    }
  }
  return false;
}

function pirulug_track_daily_visits() {
  if (
    is_admin() ||
    wp_doing_ajax() ||
    wp_doing_cron() ||
    (defined("REST_REQUEST") && REST_REQUEST) ||
    is_feed() ||
    is_preview() ||
    is_customize_preview() ||
    is_404() ||
    is_robots() ||
    is_trackback() ||
    pirulug_is_bot_request()
  ) {
    return;
  }

  $today = current_time("Y-m-d");
  $data = get_option("pirulug_daily_visits", array());

  if (!is_array($data) || !isset($data["date"]) || $data["date"] !== $today) {
    $data = array(
      "date"  => $today,
      "count" => 1,
    );
  } else {
    $data["count"] = isset($data["count"]) ? (int) $data["count"] + 1 : 1;
  }

  update_option("pirulug_daily_visits", $data, true);
}
add_action("template_redirect", "pirulug_track_daily_visits");

function pirulug_get_daily_visits() {
  $today = current_time("Y-m-d");
  $data = get_option("pirulug_daily_visits", array());

  if (is_array($data) && isset($data["date"], $data["count"]) && $data["date"] === $today) {
    return (int) $data["count"];
  }

  return 0;
}


