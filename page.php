<?php get_header(); ?>

<!-- CONTENEDOR CENTRAL DE UNA COLUMNA (PAGE LAYOUT) -->
<div class="pr-main-wrapper pr-layout-page">

  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

    <main class="pr-center-content" id="contenido">

      <!-- CABECERA DE LA PAGINA -->
      <div class="pr-distro-header-box">
        <div class="pr-distro-title-section">
          <div class="pr-distro-title-text">
            <h1><?php the_title(); ?></h1>
          </div>
        </div>
      </div>

      <!-- CUERPO DE LA PAGINA -->
      <div class="pr-panel">
        <div class="pr-panel-header">
          <span>Contenido de la Pagina</span>
        </div>
        <div class="pr-panel-body" style="line-height: 1.8; text-align: justify; padding: 20px;">
          <?php if (has_post_thumbnail()) : ?>
            <div style="margin-bottom: 15px; text-align: center;">
              <?php the_post_thumbnail("large", array("class" => "pr-post-image")); ?>
            </div>
          <?php endif; ?>
          
          <?php the_content(); ?>
        </div>
      </div>

      <!-- SECCION DE COMENTARIOS (OPCIONAL) -->
      <?php if (comments_open() || get_comments_number()) : ?>
        <div id="comentarios">
          <?php comments_template(); ?>
        </div>
      <?php endif; ?>

    </main>

  <?php endwhile; endif; ?>

</div>

<?php get_footer(); ?>
