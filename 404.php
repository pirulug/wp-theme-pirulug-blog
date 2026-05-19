<?php get_header(); ?>

<!-- CONTENEDOR CENTRAL DE UNA COLUMNA (404 LAYOUT) -->
<div class="pr-main-wrapper pr-layout-page">

  <main class="pr-center-content">

    <div class="pr-panel" style="margin-top: 20px;">
      <div class="pr-panel-header" style="background-color: var(--pr-accent-red); color: #ffffff;">
        <span>[ERROR 404] - ARCHIVO O RECURSO NO ENCONTRADO</span>
      </div>
      <div class="pr-panel-body" style="padding: 25px; line-height: 1.8;">
        
        <div class="pr-terminal-box" style="background-color: #0a0a0a; color: #ff3366; border-color: var(--pr-accent-red); padding: 15px; font-family: monospace; font-size: 12px; margin-bottom: 20px;">
          $ ping -c 1 page_url<br>
          PING page_url (127.0.0.1) 56(84) bytes of data.<br><br>
          --- page_url ping statistics ---<br>
          1 packets transmitted, 0 received, 100% packet loss, time 0ms<br><br>
          <span style="font-weight: bold; color: #ff0055;">ERROR: Host unreachable. Status code 404 (Not Found).</span>
        </div>

        <h1 style="margin-top: 0; font-size: 1.5rem; font-weight: bold; font-family: 'League Spartan', sans-serif;">Lo sentimos, la ruta especificada no existe o fue movida.</h1>
        <p>Es posible que el enlace este roto o que hayas escrito mal la direccion URL. Puedes intentar buscar de nuevo o volver a la pagina principal:</p>
        
        <div style="margin-top: 20px;">
          <a href="<?php echo esc_url(home_url("/")); ?>" class="pr-filter-button" style="text-align: center; text-decoration: none; padding: 8px 15px; display: inline-block; width: auto; background-color: var(--pr-primary); color: #ffffff; border-color: var(--pr-primary);">Volver al Inicio</a>
        </div>

      </div>
    </div>

  </main>

</div>

<?php get_footer(); ?>
