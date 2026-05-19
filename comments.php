<?php
/**
 * The template for displaying comments
 */

if (post_password_required()) {
  return;
}
?>

<div class="pr-panel">
  <div class="pr-panel-header">
    <span>Comentarios de los Lectores (<?php echo get_comments_number(); ?>)</span>
  </div>
  <div class="pr-panel-body">
    
    <!-- LISTADO DE COMENTARIOS -->
    <div id="pr-comments-list">
      <?php
      $comments = get_comments(array(
        "post_id" => $post->ID,
        "status"  => "approve",
        "order"   => "ASC"
      ));

      if ($comments) :
        foreach ($comments as $comment) :
      ?>
          <div class="pr-comment-item" id="comment-<?php comment_ID(); ?>">
            <div class="pr-comment-meta">
              <span class="pr-comment-author"><?php echo esc_html($comment->comment_author); ?></span>
              <span class="pr-comment-date"><?php echo esc_html(get_comment_date("d-M-Y H:i", $comment)); ?></span>
            </div>
            <div class="pr-comment-text">
              <?php echo wpautop(esc_html($comment->comment_content)); ?>
            </div>
          </div>
      <?php
        endforeach;
      else :
        echo "<p style=\"opacity: 0.6; padding: 10px 0;\">No hay comentarios aun. ¡Se el primero en comentar!</p>";
      endif;
      ?>
    </div>

    <!-- FORMULARIO DE NUEVO COMENTARIO (INTEGRADO CON WORDPRESS) -->
    <?php if (comments_open()) : ?>
      <div style="border-top: 1px solid var(--pr-border-color); margin-top: 15px; padding-top: 15px;">
        <h4 style="margin: 0 0 10px 0; font-family: monospace; font-size: 11px; text-transform: uppercase; color: var(--pr-secondary);">Escribir un Comentario</h4>
        <form action="<?php echo esc_url(site_url("/wp-comments-post.php")); ?>" method="post" id="pr-comment-form">
          
          <div class="pr-filter-group" style="margin-bottom: 10px;">
            <label for="author">Nombre / Nickname:</label>
            <input type="text" name="author" id="author" required style="width: 100%; padding: 6px; font-size: 11px; border: 1px solid var(--pr-border-color); background-color: var(--pr-input-bg); color: var(--pr-input-color); border-radius: 2px;">
          </div>
          
          <div class="pr-filter-group" style="margin-bottom: 10px;">
            <label for="comment">Comentario:</label>
            <textarea name="comment" id="comment" rows="4" required style="width: 100%; padding: 6px; font-size: 11px; border: 1px solid var(--pr-border-color); background-color: var(--pr-input-bg); color: var(--pr-input-color); border-radius: 2px; font-family: inherit; resize: vertical;"></textarea>
          </div>
          
          <button type="submit" class="pr-filter-button" style="width: auto; padding: 6px 15px; display: block; margin-top: 5px;">Enviar Comentario</button>
          
          <?php comment_id_fields(); ?>
        </form>
      </div>
    <?php else : ?>
      <p style="margin-top: 15px; opacity: 0.6;">Los comentarios estan cerrados para este articulo.</p>
    <?php endif; ?>

  </div>
</div>
