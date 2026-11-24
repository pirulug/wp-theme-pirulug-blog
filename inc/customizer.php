<?php
/**
 * Pirulug Blog - Personalizador Avanzado (Colores, Fuentes, Cabecera, Layout, Entradas y Pie de Pagina)
 */

if (!defined("ABSPATH")) {
  exit;
}

/**
 * Mapa de fuentes disponibles (clave => array(label, css_stack, google_family))
 */
function pirulug_get_font_choices() {
  return array(
    "DM Sans" => array(
      "label"  => "DM Sans (Predeterminada Cuerpo)",
      "stack"  => '"DM Sans", sans-serif',
      "google" => "DM+Sans:ital,opsz,wght@0,9..40,300..800;1,9..40,300..800",
    ),
    "League Spartan" => array(
      "label"  => "League Spartan (Predeterminada Titulos)",
      "stack"  => '"League Spartan", sans-serif',
      "google" => "League+Spartan:wght@400..800",
    ),
    "Inter" => array(
      "label"  => "Inter",
      "stack"  => '"Inter", sans-serif',
      "google" => "Inter:wght@400;600;700",
    ),
    "Roboto" => array(
      "label"  => "Roboto",
      "stack"  => '"Roboto", sans-serif',
      "google" => "Roboto:wght@400;500;700",
    ),
    "Open Sans" => array(
      "label"  => "Open Sans",
      "stack"  => '"Open Sans", sans-serif',
      "google" => "Open+Sans:wght@400;600;700",
    ),
    "Space Grotesk" => array(
      "label"  => "Space Grotesk",
      "stack"  => '"Space Grotesk", sans-serif',
      "google" => "Space+Grotesk:wght@400;600;700",
    ),
    "Montserrat" => array(
      "label"  => "Montserrat",
      "stack"  => '"Montserrat", sans-serif',
      "google" => "Montserrat:wght@400;600;700",
    ),
    "Poppins" => array(
      "label"  => "Poppins",
      "stack"  => '"Poppins", sans-serif',
      "google" => "Poppins:wght@400;600;700",
    ),
    "IBM Plex Sans" => array(
      "label"  => "IBM Plex Sans",
      "stack"  => '"IBM Plex Sans", sans-serif',
      "google" => "IBM+Plex+Sans:wght@400;600;700",
    ),
    "IBM Plex Mono" => array(
      "label"  => "IBM Plex Mono (Monoespaciada)",
      "stack"  => '"IBM Plex Mono", monospace',
      "google" => "IBM+Plex+Mono:wght@400;600;700",
    ),
    "JetBrains Mono" => array(
      "label"  => "JetBrains Mono (Monoespaciada)",
      "stack"  => '"JetBrains Mono", monospace',
      "google" => "JetBrains+Mono:wght@400;600;700",
    ),
    "Fira Code" => array(
      "label"  => "Fira Code (Monoespaciada)",
      "stack"  => '"Fira Code", monospace',
      "google" => "Fira+Code:wght@400;600;700",
    ),
    "Courier New" => array(
      "label"  => "Courier New (Retro Sistema)",
      "stack"  => '"Courier New", Courier, monospace',
      "google" => "",
    ),
    "System UI" => array(
      "label"  => "Fuente del Sistema (Sin Google Fonts)",
      "stack"  => 'system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
      "google" => "",
    ),
  );
}

function pirulug_get_font_select_options() {
  $fonts = pirulug_get_font_choices();
  $options = array();
  foreach ($fonts as $key => $info) {
    $options[$key] = $info["label"];
  }
  return $options;
}

/**
 * Definicion centralizada de colores personalizables (Claro y Oscuro)
 */
function pirulug_get_color_definitions() {
  return array(
    "light" => array(
      "pirulug_light_primary"      => array("label" => "Color Principal / Acento", "css_var" => "--pr-primary",      "default" => "#ff0055"),
      "pirulug_light_bg_main"      => array("label" => "Fondo Principal",          "css_var" => "--pr-bg-main",      "default" => "#f5f5f5"),
      "pirulug_light_bg_panel"     => array("label" => "Fondo de Paneles",         "css_var" => "--pr-bg-panel",     "default" => "#ffffff"),
      "pirulug_light_bg_header"    => array("label" => "Fondo de Cabeceras",       "css_var" => "--pr-bg-header",    "default" => "#e8e8e8"),
      "pirulug_light_text_color"   => array("label" => "Color de Texto",           "css_var" => "--pr-text-color",   "default" => "#111111"),
      "pirulug_light_secondary"    => array("label" => "Color de Titulos",         "css_var" => "--pr-secondary",    "default" => "#222222"),
      "pirulug_light_border_color" => array("label" => "Color de Bordes",          "css_var" => "--pr-border-color", "default" => "#cccccc"),
      "pirulug_light_nav_bg"       => array("label" => "Fondo de Navegacion",      "css_var" => "--pr-nav-bg",       "default" => "#222222"),
      "pirulug_light_btn_bg"       => array("label" => "Fondo de Botones",         "css_var" => "--pr-btn-bg",       "default" => "#333333"),
      "pirulug_light_footer_bg"    => array("label" => "Fondo de Pie de Pagina",   "css_var" => "--pr-footer-bg",    "default" => "#1e1e1e"),
    ),
    "dark" => array(
      "pirulug_dark_primary"      => array("label" => "Color Principal / Acento", "css_var" => "--pr-primary",      "default" => "#ff2e73"),
      "pirulug_dark_bg_main"      => array("label" => "Fondo Principal",          "css_var" => "--pr-bg-main",      "default" => "#0d0d0d"),
      "pirulug_dark_bg_panel"     => array("label" => "Fondo de Paneles",         "css_var" => "--pr-bg-panel",     "default" => "#161616"),
      "pirulug_dark_bg_header"    => array("label" => "Fondo de Cabeceras",       "css_var" => "--pr-bg-header",    "default" => "#202020"),
      "pirulug_dark_text_color"   => array("label" => "Color de Texto",           "css_var" => "--pr-text-color",   "default" => "#ececec"),
      "pirulug_dark_secondary"    => array("label" => "Color de Titulos",         "css_var" => "--pr-secondary",    "default" => "#e2e2e2"),
      "pirulug_dark_border_color" => array("label" => "Color de Bordes",          "css_var" => "--pr-border-color", "default" => "#303030"),
      "pirulug_dark_nav_bg"       => array("label" => "Fondo de Navegacion",      "css_var" => "--pr-nav-bg",       "default" => "#141414"),
      "pirulug_dark_btn_bg"       => array("label" => "Fondo de Botones",         "css_var" => "--pr-btn-bg",       "default" => "#2e2e2e"),
      "pirulug_dark_footer_bg"    => array("label" => "Fondo de Pie de Pagina",   "css_var" => "--pr-footer-bg",    "default" => "#121212"),
    ),
  );
}

/**
 * Callbacks de sanitizacion
 */
function pirulug_sanitize_checkbox($checked) {
  return (isset($checked) && true == $checked) ? true : false;
}

function pirulug_sanitize_font($value) {
  $fonts = pirulug_get_font_choices();
  return array_key_exists($value, $fonts) ? $value : "DM Sans";
}

function pirulug_sanitize_default_theme($value) {
  $allowed = array("auto", "light", "dark");
  return in_array($value, $allowed, true) ? $value : "auto";
}

function pirulug_sanitize_container_width($value) {
  $allowed = array("100%", "1200px", "1360px", "1440px", "1600px");
  return in_array($value, $allowed, true) ? $value : "100%";
}

function pirulug_sanitize_int_range($value, $min, $max, $default) {
  $int = absint($value);
  if ($int < $min || $int > $max) {
    return $default;
  }
  return $int;
}

/**
 * Registro completo de paneles, secciones, ajustes y controles en el Personalizador
 */
function pirulug_customize_register($wp_customize) {
  // Panel principal del tema
  $wp_customize->add_panel("pirulug_theme_panel", array(
    "title"       => __("Personalizacion Pirulug Blog", "pirulug"),
    "description" => __("Personaliza colores (claro/oscuro), fuentes, cabecera, diseño, entradas y pie de pagina.", "pirulug"),
    "priority"    => 20,
  ));

  // =========================================================================
  // 1. SECCION: COLORES - MODO CLARO
  // =========================================================================
  $wp_customize->add_section("pirulug_colors_light_section", array(
    "title"       => __("Colores - Modo Claro", "pirulug"),
    "panel"       => "pirulug_theme_panel",
    "priority"    => 10,
    "description" => __("Ajusta la paleta de colores para el modo claro.", "pirulug"),
  ));

  // =========================================================================
  // 2. SECCION: COLORES - MODO OSCURO
  // =========================================================================
  $wp_customize->add_section("pirulug_colors_dark_section", array(
    "title"       => __("Colores - Modo Oscuro", "pirulug"),
    "panel"       => "pirulug_theme_panel",
    "priority"    => 15,
    "description" => __("Ajusta la paleta de colores para el modo oscuro.", "pirulug"),
  ));

  $color_defs = pirulug_get_color_definitions();
  foreach ($color_defs as $mode => $colors) {
    $section_id = ($mode === "light") ? "pirulug_colors_light_section" : "pirulug_colors_dark_section";
    foreach ($colors as $setting_id => $cfg) {
      $wp_customize->add_setting($setting_id, array(
        "default"           => $cfg["default"],
        "sanitize_callback" => "sanitize_hex_color",
        "transport"         => "postMessage",
      ));
      $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, $setting_id, array(
        "label"   => __($cfg["label"], "pirulug"),
        "section" => $section_id,
      )));
    }
  }

  // =========================================================================
  // 3. SECCION: TIPOGRAFIA Y ESTILO
  // =========================================================================
  $wp_customize->add_section("pirulug_typography_section", array(
    "title"       => __("Fuentes y Estilo", "pirulug"),
    "panel"       => "pirulug_theme_panel",
    "priority"    => 20,
    "description" => __("Elige las fuentes de texto, encabezados, logo, tamaño base y redondeado de bordes.", "pirulug"),
  ));

  $font_options = pirulug_get_font_select_options();

  $wp_customize->add_setting("pirulug_font_body", array(
    "default"           => "DM Sans",
    "sanitize_callback" => "pirulug_sanitize_font",
    "transport"         => "refresh",
  ));
  $wp_customize->add_control("pirulug_font_body", array(
    "label"   => __("Fuente del Cuerpo (Texto)", "pirulug"),
    "section" => "pirulug_typography_section",
    "type"    => "select",
    "choices" => $font_options,
  ));

  $wp_customize->add_setting("pirulug_font_heading", array(
    "default"           => "League Spartan",
    "sanitize_callback" => "pirulug_sanitize_font",
    "transport"         => "refresh",
  ));
  $wp_customize->add_control("pirulug_font_heading", array(
    "label"   => __("Fuente de Encabezados (H1-H6 y Paneles)", "pirulug"),
    "section" => "pirulug_typography_section",
    "type"    => "select",
    "choices" => $font_options,
  ));

  $wp_customize->add_setting("pirulug_font_logo", array(
    "default"           => "Courier New",
    "sanitize_callback" => "pirulug_sanitize_font",
    "transport"         => "refresh",
  ));
  $wp_customize->add_control("pirulug_font_logo", array(
    "label"   => __("Fuente del Titulo del Sitio", "pirulug"),
    "section" => "pirulug_typography_section",
    "type"    => "select",
    "choices" => $font_options,
  ));

  $wp_customize->add_setting("pirulug_font_size_base", array(
    "default"           => 14,
    "sanitize_callback" => function($val) { return pirulug_sanitize_int_range($val, 12, 20, 14); },
    "transport"         => "postMessage",
  ));
  $wp_customize->add_control("pirulug_font_size_base", array(
    "label"       => __("Tamaño de Fuente Base (px)", "pirulug"),
    "section"     => "pirulug_typography_section",
    "type"        => "range",
    "input_attrs" => array("min" => 12, "max" => 20, "step" => 1),
  ));

  $wp_customize->add_setting("pirulug_border_radius", array(
    "default"           => 2,
    "sanitize_callback" => function($val) { return pirulug_sanitize_int_range($val, 0, 14, 2); },
    "transport"         => "postMessage",
  ));
  $wp_customize->add_control("pirulug_border_radius", array(
    "label"       => __("Redondeado de Bordes (px)", "pirulug"),
    "section"     => "pirulug_typography_section",
    "type"        => "range",
    "input_attrs" => array("min" => 0, "max" => 14, "step" => 1),
  ));

  // =========================================================================
  // 4. SECCION: CABECERA Y BARRA SUPERIOR
  // =========================================================================
  $wp_customize->add_section("pirulug_header_section", array(
    "title"       => __("Cabecera y Barra Superior", "pirulug"),
    "panel"       => "pirulug_theme_panel",
    "priority"    => 25,
    "description" => __("Controla el modo de color inicial y los elementos visibles en la cabecera.", "pirulug"),
  ));

  $wp_customize->add_setting("pirulug_default_theme_mode", array(
    "default"           => "auto",
    "sanitize_callback" => "pirulug_sanitize_default_theme",
    "transport"         => "refresh",
  ));
  $wp_customize->add_control("pirulug_default_theme_mode", array(
    "label"   => __("Modo de Color Inicial", "pirulug"),
    "section" => "pirulug_header_section",
    "type"    => "select",
    "choices" => array(
      "auto"  => __("Automatico (segun sistema del visitante)", "pirulug"),
      "light" => __("Modo Claro por defecto", "pirulug"),
      "dark"  => __("Modo Oscuro por defecto", "pirulug"),
    ),
  ));

  $header_toggles = array(
    "pirulug_show_top_bar"       => array("label" => "Mostrar Barra Superior de Estadisticas", "default" => true),
    "pirulug_show_post_count"    => array("label" => "Mostrar Contador de Articulos",          "default" => true),
    "pirulug_show_daily_visits"  => array("label" => "Mostrar Contador de Visitas Hoy",        "default" => true),
    "pirulug_show_theme_toggle"  => array("label" => "Mostrar Boton de Modo Oscuro / Claro",   "default" => true),
    "pirulug_show_logo_box"      => array("label" => "Mostrar Caja Retro de Iniciales",        "default" => true),
    "pirulug_show_header_search" => array("label" => "Mostrar Buscador Rapido en Cabecera",    "default" => true),
  );
  foreach ($header_toggles as $id => $cfg) {
    $wp_customize->add_setting($id, array(
      "default"           => $cfg["default"],
      "sanitize_callback" => "pirulug_sanitize_checkbox",
      "transport"         => "refresh",
    ));
    $wp_customize->add_control($id, array(
      "label"   => __($cfg["label"], "pirulug"),
      "section" => "pirulug_header_section",
      "type"    => "checkbox",
    ));
  }

  // =========================================================================
  // 5. SECCION: DISEÑO Y PORTADA (LAYOUT)
  // =========================================================================
  $wp_customize->add_section("pirulug_layout_section", array(
    "title"       => __("Diseño y Portada", "pirulug"),
    "panel"       => "pirulug_theme_panel",
    "priority"    => 30,
    "description" => __("Ajusta el ancho del sitio, sidebars, caja destacada y extractos.", "pirulug"),
  ));

  $wp_customize->add_setting("pirulug_container_max_width", array(
    "default"           => "100%",
    "sanitize_callback" => "pirulug_sanitize_container_width",
    "transport"         => "postMessage",
  ));
  $wp_customize->add_control("pirulug_container_max_width", array(
    "label"   => __("Ancho Maximo del Sitio", "pirulug"),
    "section" => "pirulug_layout_section",
    "type"    => "select",
    "choices" => array(
      "100%"   => __("Ancho Completo (100%)", "pirulug"),
      "1200px" => "1200px",
      "1360px" => "1360px",
      "1440px" => "1440px",
      "1600px" => "1600px",
    ),
  ));

  $wp_customize->add_setting("pirulug_sidebar_width", array(
    "default"           => 280,
    "sanitize_callback" => function($val) { return pirulug_sanitize_int_range($val, 220, 340, 280); },
    "transport"         => "postMessage",
  ));
  $wp_customize->add_control("pirulug_sidebar_width", array(
    "label"       => __("Ancho de Columnas Laterales (px)", "pirulug"),
    "section"     => "pirulug_layout_section",
    "type"        => "range",
    "input_attrs" => array("min" => 220, "max" => 340, "step" => 10),
  ));

  $wp_customize->add_setting("pirulug_excerpt_words", array(
    "default"           => 45,
    "sanitize_callback" => function($val) { return pirulug_sanitize_int_range($val, 15, 100, 45); },
    "transport"         => "refresh",
  ));
  $wp_customize->add_control("pirulug_excerpt_words", array(
    "label"       => __("Palabras en el Extracto de Articulos", "pirulug"),
    "section"     => "pirulug_layout_section",
    "type"        => "number",
    "input_attrs" => array("min" => 15, "max" => 100, "step" => 5),
  ));

  $wp_customize->add_setting("pirulug_show_left_filter", array(
    "default"           => true,
    "sanitize_callback" => "pirulug_sanitize_checkbox",
    "transport"         => "refresh",
  ));
  $wp_customize->add_control("pirulug_show_left_filter", array(
    "label"   => __("Mostrar Panel de Filtro de Contenido", "pirulug"),
    "section" => "pirulug_layout_section",
    "type"    => "checkbox",
  ));

  $wp_customize->add_setting("pirulug_show_recent_releases", array(
    "default"           => true,
    "sanitize_callback" => "pirulug_sanitize_checkbox",
    "transport"         => "refresh",
  ));
  $wp_customize->add_control("pirulug_show_recent_releases", array(
    "label"   => __("Mostrar Panel de Ultimos Lanzamientos", "pirulug"),
    "section" => "pirulug_layout_section",
    "type"    => "checkbox",
  ));

  $wp_customize->add_setting("pirulug_recent_releases_count", array(
    "default"           => 5,
    "sanitize_callback" => function($val) { return pirulug_sanitize_int_range($val, 1, 15, 5); },
    "transport"         => "refresh",
  ));
  $wp_customize->add_control("pirulug_recent_releases_count", array(
    "label"       => __("Cantidad de Ultimos Lanzamientos", "pirulug"),
    "section"     => "pirulug_layout_section",
    "type"        => "number",
    "input_attrs" => array("min" => 1, "max" => 15, "step" => 1),
  ));

  $wp_customize->add_setting("pirulug_show_spotlight", array(
    "default"           => true,
    "sanitize_callback" => "pirulug_sanitize_checkbox",
    "transport"         => "refresh",
  ));
  $wp_customize->add_control("pirulug_show_spotlight", array(
    "label"   => __("Mostrar Caja Destacada (Spotlight)", "pirulug"),
    "section" => "pirulug_layout_section",
    "type"    => "checkbox",
  ));

  $wp_customize->add_setting("pirulug_spotlight_title", array(
    "default"           => "Destacado Pirulug Tech",
    "sanitize_callback" => "sanitize_text_field",
    "transport"         => "postMessage",
  ));
  $wp_customize->add_control("pirulug_spotlight_title", array(
    "label"   => __("Titulo de Caja Destacada", "pirulug"),
    "section" => "pirulug_layout_section",
    "type"    => "text",
  ));

  $wp_customize->add_setting("pirulug_spotlight_text", array(
    "default"           => "Bienvenido a nuestro portal de tecnologia estilo vintage. Explora noticias, analisis de lenguajes de programacion y optimizacion frontend.",
    "sanitize_callback" => "sanitize_textarea_field",
    "transport"         => "postMessage",
  ));
  $wp_customize->add_control("pirulug_spotlight_text", array(
    "label"   => __("Texto de Caja Destacada", "pirulug"),
    "section" => "pirulug_layout_section",
    "type"    => "textarea",
  ));

  // =========================================================================
  // 6. SECCION: ENTRADAS INDIVIDUALES (SINGLE POST)
  // =========================================================================
  $wp_customize->add_section("pirulug_single_section", array(
    "title"       => __("Entradas (Articulos)", "pirulug"),
    "panel"       => "pirulug_theme_panel",
    "priority"    => 35,
    "description" => __("Configura los bloques visibles al leer un articulo.", "pirulug"),
  ));

  $single_toggles = array(
    "pirulug_single_show_meta"    => array("label" => "Mostrar Panel de Detalles del Articulo", "default" => true),
    "pirulug_single_show_toc"     => array("label" => "Mostrar Tabla de Contenidos",            "default" => true),
    "pirulug_single_show_share"   => array("label" => "Mostrar Panel para Compartir",           "default" => true),
    "pirulug_single_show_related" => array("label" => "Mostrar Articulos Relacionados",         "default" => true),
  );
  foreach ($single_toggles as $id => $cfg) {
    $wp_customize->add_setting($id, array(
      "default"           => $cfg["default"],
      "sanitize_callback" => "pirulug_sanitize_checkbox",
      "transport"         => "refresh",
    ));
    $wp_customize->add_control($id, array(
      "label"   => __($cfg["label"], "pirulug"),
      "section" => "pirulug_single_section",
      "type"    => "checkbox",
    ));
  }

  $wp_customize->add_setting("pirulug_single_related_count", array(
    "default"           => 3,
    "sanitize_callback" => function($val) { return pirulug_sanitize_int_range($val, 1, 8, 3); },
    "transport"         => "refresh",
  ));
  $wp_customize->add_control("pirulug_single_related_count", array(
    "label"       => __("Cantidad de Articulos Relacionados", "pirulug"),
    "section"     => "pirulug_single_section",
    "type"        => "number",
    "input_attrs" => array("min" => 1, "max" => 8, "step" => 1),
  ));

  // =========================================================================
  // 7. SECCIONES DE PIE DE PAGINA (MANTIENEN CLAVES EXISTENTES)
  // =========================================================================
  $wp_customize->add_section("pirulug_footer_about_section", array(
    "title"       => __("Pie de Pagina - Acerca de mi", "pirulug"),
    "panel"       => "pirulug_theme_panel",
    "priority"    => 40,
    "description" => __("Personaliza el texto de biografia y enlaces sociales del pie de pagina.", "pirulug"),
  ));

  $wp_customize->add_section("pirulug_footer_topics_section", array(
    "title"       => __("Pie de Pagina - Temas Relacionados", "pirulug"),
    "panel"       => "pirulug_theme_panel",
    "priority"    => 41,
    "description" => __("Personaliza la columna de temas relacionados del pie de pagina.", "pirulug"),
  ));

  $wp_customize->add_section("pirulug_footer_license_section", array(
    "title"       => __("Pie de Pagina - Paginas Legales", "pirulug"),
    "panel"       => "pirulug_theme_panel",
    "priority"    => 42,
    "description" => __("Personaliza las paginas legales del pie de pagina.", "pirulug"),
  ));

  $wp_customize->add_section("pirulug_footer_copyright_section", array(
    "title"       => __("Pie de Pagina - Copyright", "pirulug"),
    "panel"       => "pirulug_theme_panel",
    "priority"    => 43,
    "description" => __("Personaliza el texto de derechos de autor. Usa {year} para el año actual y {sitename} para el nombre del sitio.", "pirulug"),
  ));

  // Acerca de mi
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

  // Paginas legales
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

  // Temas relacionados
  $wp_customize->add_setting("pirulug_footer_categories_number", array(
    "default"           => 5,
    "sanitize_callback" => "absint",
    "transport"         => "postMessage",
  ));
  $wp_customize->add_control("pirulug_footer_categories_number", array(
    "label"       => __("Numero de Temas Relacionados", "pirulug"),
    "section"     => "pirulug_footer_topics_section",
    "type"        => "number",
    "input_attrs" => array("min" => 1, "max" => 10, "step" => 1),
  ));

  // Copyright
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

  // Refresco selectivo (iconos de lapiz en el Personalizador)
  if (isset($wp_customize->selective_refresh)) {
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
        $output .= "<p>" . esc_html($about_text) . "</p>";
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
        } elseif (is_customize_preview()) {
          $output .= "<li><a href=\"#\" style=\"color: var(--pr-footer-muted);\">[Seleccionar Aviso Legal]</a></li>";
        }
        if ($page_2) {
          $output .= "<li><a href=\"" . esc_url(get_permalink($page_2)) . "\">" . esc_html(get_the_title($page_2)) . "</a></li>";
        } elseif (is_customize_preview()) {
          $output .= "<li><a href=\"#\" style=\"color: var(--pr-footer-muted);\">[Seleccionar Terminos]</a></li>";
        }
        $output .= "</ul>";
        $output .= "</div>";
        return $output;
      },
    ));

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
 * Carga dinamica de Google Fonts segun la seleccion del Personalizador
 */
function pirulug_enqueue_google_fonts() {
  $fonts = pirulug_get_font_choices();
  $selected = array(
    get_theme_mod("pirulug_font_body", "DM Sans"),
    get_theme_mod("pirulug_font_heading", "League Spartan"),
    get_theme_mod("pirulug_font_logo", "Courier New"),
  );

  $families = array();
  foreach (array_unique($selected) as $font_key) {
    if (isset($fonts[$font_key]) && !empty($fonts[$font_key]["google"])) {
      $families[] = "family=" . $fonts[$font_key]["google"];
    }
  }

  if (!empty($families)) {
    $url = "https://fonts.googleapis.com/css2?" . implode("&", $families) . "&display=swap";
    wp_enqueue_style("pirulug-google-fonts", $url, array(), null);
  }
}
add_action("wp_enqueue_scripts", "pirulug_enqueue_google_fonts", 5);

/**
 * Genera el CSS dinamico con las variables personalizadas en <head>
 */
function pirulug_customizer_css() {
  $color_defs = pirulug_get_color_definitions();
  $fonts = pirulug_get_font_choices();

  $body_font_key = get_theme_mod("pirulug_font_body", "DM Sans");
  $heading_font_key = get_theme_mod("pirulug_font_heading", "League Spartan");
  $logo_font_key = get_theme_mod("pirulug_font_logo", "Courier New");

  $font_body = isset($fonts[$body_font_key]) ? $fonts[$body_font_key]["stack"] : $fonts["DM Sans"]["stack"];
  $font_heading = isset($fonts[$heading_font_key]) ? $fonts[$heading_font_key]["stack"] : $fonts["League Spartan"]["stack"];
  $font_logo = isset($fonts[$logo_font_key]) ? $fonts[$logo_font_key]["stack"] : $fonts["Courier New"]["stack"];

  $font_size_base = pirulug_sanitize_int_range(get_theme_mod("pirulug_font_size_base", 14), 12, 20, 14);
  $border_radius = pirulug_sanitize_int_range(get_theme_mod("pirulug_border_radius", 2), 0, 14, 2);
  $container_max = pirulug_sanitize_container_width(get_theme_mod("pirulug_container_max_width", "100%"));
  $sidebar_width = pirulug_sanitize_int_range(get_theme_mod("pirulug_sidebar_width", 280), 220, 340, 280);

  $light_vars = array(
    "--pr-font-body: " . $font_body,
    "--pr-font-heading: " . $font_heading,
    "--pr-font-logo: " . $font_logo,
    "--pr-font-size-base: " . $font_size_base . "px",
    "--pr-radius: " . $border_radius . "px",
    "--pr-container-max-width: " . $container_max,
    "--pr-sidebar-width: " . $sidebar_width . "px",
  );

  foreach ($color_defs["light"] as $setting_id => $cfg) {
    $val = sanitize_hex_color(get_theme_mod($setting_id, $cfg["default"]));
    if ($val) {
      $light_vars[] = $cfg["css_var"] . ": " . $val;
    }
  }

  $dark_vars = array();
  foreach ($color_defs["dark"] as $setting_id => $cfg) {
    $val = sanitize_hex_color(get_theme_mod($setting_id, $cfg["default"]));
    if ($val) {
      $dark_vars[] = $cfg["css_var"] . ": " . $val;
    }
  }

  $css = ":root { " . implode("; ", $light_vars) . "; }\n";
  if (!empty($dark_vars)) {
    $css .= 'html[data-theme="dark"] { ' . implode("; ", $dark_vars) . "; }\n";
  }

  echo "<style id=\"pirulug-customizer-css\">\n" . $css . "</style>\n";
}
add_action("wp_head", "pirulug_customizer_css", 99);

/**
 * Script de vista previa en vivo para el Personalizador
 */
function pirulug_customize_preview_js() {
  $theme_dir = get_template_directory();
  $theme_uri = get_template_directory_uri();

  wp_enqueue_script(
    "pirulug-customizer-preview",
    $theme_uri . "/js/customizer.js",
    array("customize-preview"),
    filemtime($theme_dir . "/js/customizer.js"),
    true
  );

  wp_localize_script("pirulug-customizer-preview", "pirulugCustomizerMap", pirulug_get_color_definitions());
}
add_action("customize_preview_init", "pirulug_customize_preview_js");
