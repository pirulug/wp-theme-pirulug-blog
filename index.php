<?php get_header(); ?>

<!-- CONTENEDOR CENTRAL DE TRES COLUMNAS RESPONSIVAS (HOME LAYOUT) -->
<div class="pr-main-wrapper pr-layout-home">

  <!-- ================= COLUMNA IZQUIERDA: FILTROS Y LANZAMIENTOS ================= -->
  <aside class="pr-left-sidebar">

    <!-- FILTRO DE BUSQUEDA AVANZADO -->
    <?php if (get_theme_mod("pirulug_show_left_filter", true)) : ?>
    <div class="pr-panel">
      <div class="pr-panel-header">
        <span>Filtro de Contenido</span>
      </div>
      <div class="pr-panel-body">
        <form method="get" action="<?php echo esc_url(home_url("/")); ?>" class="pr-panel-body-filters">
          <div class="pr-filter-group">
            <label for="pr-select-category">Categoria:</label>
            <select name="cat" id="pr-select-category">
              <option value="">Cualquier Categoria</option>
              <?php
              $categories = get_categories();
              foreach ($categories as $cat) {
                echo "<option value=\"" . esc_attr($cat->term_id) . "\">" . esc_html($cat->name) . "</option>";
              }
              ?>
            </select>
          </div>
          <div class="pr-filter-group">
            <label for="pr-select-difficulty">Filtro de Autor:</label>
            <select name="author" id="pr-select-difficulty">
              <option value="">Cualquier Autor</option>
              <?php
              $users = get_users();
              foreach ($users as $user) {
                echo "<option value=\"" . esc_attr($user->ID) . "\">" . esc_html($user->display_name) . "</option>";
              }
              ?>
            </select>
          </div>
          <button type="submit" class="pr-filter-button">Buscar Temas</button>
        </form>
      </div>
    </div>
    <?php endif; ?>

    <!-- LANZAMIENTOS RAPIDOS (ULTIMOS ARTICULOS) -->
    <?php if (get_theme_mod("pirulug_show_recent_releases", true)) : ?>
    <div class="pr-panel">
      <div class="pr-panel-header">
        <span>Ultimos Lanzamientos</span>
      </div>
      <div class="pr-panel-body" style="padding: 5px;">
        <?php
        $recent_posts = new WP_Query(array(
          "posts_per_page" => absint(get_theme_mod("pirulug_recent_releases_count", 5)),
          "post_status"    => "publish"
        ));
        if ($recent_posts->have_posts()) :
          while ($recent_posts->have_posts()) : $recent_posts->the_post();
        ?>
            <div class="pr-release-list-item">
              <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              <span class="pr-date"><?php echo get_the_date("d-M"); ?></span>
            </div>
        <?php
          endwhile;
          wp_reset_postdata();
        else :
          echo "<p style=\"padding: 10px; margin: 0;\">No hay publicaciones aun.</p>";
        endif;
        ?>
      </div>
    </div>
    <?php endif; ?>

    <!-- SPOTLIGHT / ARTICULO DESTACADO -->
    <?php if (get_theme_mod("pirulug_show_spotlight", true)) : ?>
    <div class="pr-spotlight-box">
      <h3><?php echo esc_html(get_theme_mod("pirulug_spotlight_title", "Destacado Pirulug Tech")); ?></h3>
      <p style="margin: 5px 0 0 0; line-height: 1.5;">
        <?php echo esc_html(get_theme_mod("pirulug_spotlight_text", "Bienvenido a nuestro portal de tecnologia estilo vintage. Explora noticias, analisis de lenguajes de programacion y optimizacion frontend.")); ?>
      </p>
    </div>
    <?php endif; ?>

  </aside>

  <!-- ================= COLUMNA CENTRAL: NOTICIAS / ARTICULOS ================= -->
  <main class="pr-center-content">

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      <article class="pr-news-article" id="post-<?php the_ID(); ?>">
        <div class="pr-news-header">
          <a href="<?php the_permalink(); ?>">
            <h2 class="pr-news-title"><?php the_title(); ?></h2>
          </a>
          <span class="pr-news-date"><?php echo get_the_date(); ?></span>
        </div>
        <div class="pr-news-content">
          <?php if (has_post_thumbnail()) : ?>
            <a href="<?php the_permalink(); ?>">
              <?php the_post_thumbnail("large", array("class" => "pr-news-image")); ?>
            </a>
          <?php endif; ?>
          <p><?php echo wp_trim_words(get_the_excerpt(), absint(get_theme_mod("pirulug_excerpt_words", 45))); ?></p>
        </div>
        <div class="pr-news-actions">
          <?php
          $tags = get_the_tags();
          if ($tags) {
            $tags = array_slice($tags, 0, 3);
            $tag_links = array();
            foreach ($tags as $tag) {
              $tag_links[] = "<a href=\"" . esc_url(get_tag_link($tag->term_id)) . "\">" . esc_html($tag->name) . "</a>";
            }
            echo "<span>Tags: " . implode(", ", $tag_links) . "</span>";
          } else {
            // Echo an empty span to preserve space/layout alignment if needed, or nothing
            echo "<span></span>";
          }
          ?>
          <a href="<?php the_permalink(); ?>" style="font-weight: bold;">Leer articulo completo →</a>
        </div>
      </article>
    <?php endwhile; else : ?>
      <div class="pr-panel">
        <div class="pr-panel-body">
          <p>No se encontraron articulos que coincidan con la busqueda.</p>
        </div>
      </div>
    <?php endif; ?>

    <!-- PAGINACION VINTAGE -->
    <?php
    $links = paginate_links(array(
      "prev_text" => "« Anterior",
      "next_text" => "Siguiente »",
      "type"      => "array",
    ));
    if ($links) {
      echo "<div class=\"pr-pagination\">";
      foreach ($links as $link) {
        $link = str_replace("page-numbers", "pr-page-btn", $link);
        $link = str_replace("current", "pr-active", $link);
        echo $link;
      }
      echo "</div>";
    }
    ?>

  </main>

  <!-- ================= COLUMNA DERECHA (POPULARIDAD Y CONSOLA) ================= -->
  <aside class="pr-right-sidebar">
    <?php if (is_active_sidebar("sidebar-right")) : ?>
      <?php dynamic_sidebar("sidebar-right"); ?>
    <?php else : ?>
      <div class="pr-panel">
        <div class="pr-panel-header">
          <span>Sidebar Derecho</span>
        </div>
        <div class="pr-panel-body">
          <p style="margin: 0; text-align: center; color: var(--pr-text-muted);">Agrega widgets aqui para mostrarlos en la columna derecha.</p>
        </div>
      </div>
    <?php endif; ?>
  </aside>

</div>

<?php get_footer(); ?>
