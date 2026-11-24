<?php
/**
 * Pirulug Theme Functions and Definitions
 */

define("PIRULUG_THEME_VERSION", "2026-11-03");

function pirulug_theme_setup() {
  // Soporte para titulos dinamicos gestionados por WordPress
  add_theme_support("title-tag");

  // Soporte para imagenes destacadas (thumbnails)
  add_theme_support("post-thumbnails");

  // Soporte para refresco selectivo de widgets y personalizaciones (iconos de lapiz)
  add_theme_support("customize-selective-refresh-widgets");

  // Soporte para logo personalizado desde Apariencia -> Personalizar -> Identidad del sitio
  add_theme_support("custom-logo", array(
    "height"      => 60,
    "width"       => 200,
    "flex-height" => true,
    "flex-width"  => true,
  ));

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

// Cargar modulo de personalizacion del tema (Colores, Fuentes, Cabecera, Layout, Entradas y Pie de Pagina)
require_once get_template_directory() . "/inc/customizer.php";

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


