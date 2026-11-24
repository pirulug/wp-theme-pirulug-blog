<?php get_header(); ?>

<?php
$show_meta    = get_theme_mod("pirulug_single_show_meta", true);
$show_toc     = get_theme_mod("pirulug_single_show_toc", true);
$show_share   = get_theme_mod("pirulug_single_show_share", true);
$show_related = get_theme_mod("pirulug_single_show_related", true);
$has_sidebar  = ($show_meta || $show_toc || $show_share);
?>

<!-- CONTENEDOR CENTRAL DE DOS COLUMNAS RESPONSIVAS (POST LAYOUT) -->
<div class="pr-main-wrapper <?php echo $has_sidebar ? "pr-layout-post" : "pr-layout-page"; ?>">

  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

    <?php if ($has_sidebar) : ?>
    <!-- ================= COLUMNA IZQUIERDA: METADATOS TECNICOS ================= -->
    <aside class="pr-left-sidebar" id="detalles">

      <!-- PANEL DE METADATOS RAPIDOS -->
      <?php if ($show_meta) : ?>
      <div class="pr-panel">
        <div class="pr-panel-header">
          <span>Detalles del Articulo</span>
        </div>
        <div class="pr-panel-body" style="padding: 0;">
          <ul class="pr-meta-list">
            <li>
              <span class="pr-meta-label">Autor:</span>
              <span class="pr-meta-value"><?php the_author(); ?></span>
            </li>
            <li>
              <span class="pr-meta-label">Categoria:</span>
              <span class="pr-meta-value"><?php the_category(", "); ?></span>
            </li>
            <li>
              <span class="pr-meta-label">Fecha:</span>
              <span class="pr-meta-value"><?php echo get_the_date("d-M-Y"); ?></span>
            </li>
            <li>
              <span class="pr-meta-label">Comentarios:</span>
              <span class="pr-meta-value"><a href="#comentarios"><?php echo get_comments_number(); ?></a></span>
            </li>
            <li>
              <span class="pr-meta-label">Dificultad:</span>
              <span class="pr-meta-value">General</span>
            </li>
          </ul>
        </div>
      </div>
      <?php endif; ?>

      <!-- TABLA DE CONTENIDOS -->
      <?php if ($show_toc) : ?>
      <div class="pr-panel">
        <div class="pr-panel-header">
          <span>Tabla de Contenidos</span>
        </div>
        <div class="pr-panel-body" style="padding: 0;">
          <ul class="pr-toc-list">
            <li><a href="#analisis">1. Contenido Principal</a></li>
            <?php if ($show_related) : ?>
            <li><a href="#relacionados">2. Articulos Relacionados</a></li>
            <?php endif; ?>
            <li><a href="#comentarios">3. Comentarios</a></li>
          </ul>
        </div>
      </div>
      <?php endif; ?>

      <!-- COMPARTIR EN REDES SOCIALES -->
      <?php if ($show_share) : ?>
      <div class="pr-panel">
        <div class="pr-panel-header">
          <span>Compartir Articulo</span>
        </div>
        <div class="pr-panel-body" style="padding: 0;">
          <?php $post_url = esc_url(get_permalink()); ?>
          <ul class="pr-share-list">
            <li><a href="https://twitter.com/share?url=<?php echo $post_url; ?>" target="_blank" rel="noopener noreferrer">Twitter / X</a></li>
            <li><a href="https://www.linkedin.com/shareArticle?url=<?php echo $post_url; ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a></li>
            <li><a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $post_url; ?>" target="_blank" rel="noopener noreferrer">Facebook</a></li>
            <li><a href="mailto:?subject=<?php the_title_attribute(); ?>&body=<?php echo $post_url; ?>">Correo Electronico</a></li>
          </ul>
        </div>
      </div>
      <?php endif; ?>

    </aside>
    <?php endif; ?>

    <!-- ================= COLUMNA CENTRAL: CONTENIDO DEL POST ================= -->
    <main class="pr-center-content" id="contenido">

      <!-- CABECERA DEL POST -->
      <div class="pr-distro-header-box">
        <div class="pr-distro-title-section">
          <div class="pr-distro-title-text">
            <h1><?php the_title(); ?></h1>
            <p>Publicado en <?php the_category(", "); ?> por <?php the_author(); ?>.</p>
          </div>
        </div>
      </div>

      <!-- CUERPO DEL ARTICULO -->
      <div class="pr-panel" id="analisis">
        <div class="pr-panel-header">
          <span>Lectura del Articulo</span>
        </div>
        <div class="pr-panel-body" style="line-height: 1.8; text-align: justify; padding: 15px;">
          <?php if (has_post_thumbnail()) : ?>
            <div style="margin-bottom: 15px; text-align: center;">
              <?php the_post_thumbnail("large", array("class" => "pr-post-image")); ?>
            </div>
          <?php endif; ?>
          
          <?php the_content(); ?>
        </div>
      </div>

      <!-- NAVEGACION DE ARTICULOS (ANTERIOR - SIGUIENTE) -->
      <div class="pr-post-navigation">
        <div class="pr-nav-link">
          <?php previous_post_link("%link", "« Anterior: %title"); ?>
        </div>
        <div class="pr-nav-link" style="text-align: right;">
          <?php next_post_link("%link", "Siguiente: %title »"); ?>
        </div>
      </div>

      <!-- ARTICULOS RELACIONADOS -->
      <?php
      $categories = $show_related ? wp_get_post_categories($post->ID) : array();
      if ($categories) {
        $args = array(
          "category__in"   => $categories,
          "post__not_in"   => array($post->ID),
          "posts_per_page" => absint(get_theme_mod("pirulug_single_related_count", 3)),
          "post_status"    => "publish"
        );
        $related_query = new WP_Query($args);
        if ($related_query->have_posts()) :
      ?>
          <div class="pr-panel" id="relacionados">
            <div class="pr-panel-header">
              <span>Articulos Relacionados</span>
            </div>
            <div class="pr-panel-body">
              <ul style="margin: 0; padding-left: 15px; line-height: 1.8;">
                <?php while ($related_query->have_posts()) : $related_query->the_post(); ?>
                  <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a> <span style="color: var(--pr-text-muted); font-family: monospace; font-size: 10px;">(<?php echo get_the_date("d-M-Y"); ?>)</span></li>
                <?php endwhile; ?>
              </ul>
            </div>
          </div>
      <?php
        endif;
        wp_reset_postdata();
      }
      ?>

      <!-- SECCION DE COMENTARIOS VINTAGE -->
      <?php if (comments_open() || get_comments_number()) : ?>
        <div id="comentarios">
          <?php comments_template(); ?>
        </div>
      <?php endif; ?>

    </main>

  <?php endwhile; endif; ?>

</div>

<?php get_footer(); ?>
