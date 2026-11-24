# Changelog

Historial de versiones del tema **Pirulug Blog** (`wp-theme-pirulug-blog`).
El proyecto utiliza el formato de versionado `AAAA-MM-NN` (año, mes y número de cambio mensual que se reinicia en `01` cada mes).

## [2026-11-03] - 2026-11-24 13:40

- **Responsable:** pirulug
- **Archivos modificados:** `VERSION`, `CHANGELOG.md`, `README.md`, `style.css`, `functions.php`, `inc/customizer.php`, `js/customizer.js`, `js/script.js`, `css/style.css`, `header.php`, `index.php`, `search.php`, `single.php`

### Added
- Panel completo **Personalizacion Pirulug Blog** en el Personalizador de WordPress (`inc/customizer.php`) con vista previa en vivo (`js/customizer.js`).
- Personalización independiente de colores para **Modo Claro** y **Modo Oscuro** (acento, fondos, paneles, cabeceras, texto, títulos, bordes, navegación, botones y pie de página).
- Selector de fuentes (cuerpo, encabezados y título del sitio) con carga dinámica de Google Fonts, tamaño de fuente base y redondeado de bordes.
- Soporte para logo personalizado (`custom-logo`), modo de color inicial (`auto` / `light` / `dark`), toggles de visibilidad en cabecera, portada y entradas, ancho máximo del contenedor, ancho de sidebars y caja destacada editable.

### Changed
- Refactorización de la configuración del Personalizador desde `functions.php` hacia el módulo dedicado `inc/customizer.php`.
- Sustitución de `@import` estático de Google Fonts en `css/style.css` por carga dinámica según las fuentes seleccionadas y variables CSS (`--pr-font-*`, `--pr-radius`, `--pr-container-max-width`, `--pr-sidebar-width`).

## [2026-11-02] - 2026-11-24 13:18

- **Responsable:** pirulug
- **Archivos modificados:** `VERSION`, `CHANGELOG.md`, `README.md`, `LICENSE`, `style.css`, `footer.php`, `functions.php`

### Added
- Licencia MIT en el archivo `LICENSE`, encabezados `License` / `License URI` en `style.css` y referencia en `README.md`.
- Crédito del autor **Pirulug** con enlace al repositorio en el pie de página (`footer.php` y vista previa selectiva del Personalizador en `functions.php`).

### Fixed
- Corrección del dominio de `pirulug.pw` a `pirulug.com` en `style.css` (`Theme URI` y `Author URI`) y `README.md`.

## [2026-11-01] - 2026-11-24 13:09

- **Responsable:** pirulug
- **Archivos modificados:** `VERSION`, `README.md`, `CHANGELOG.md`, `style.css`, `functions.php`, `header.php`, `footer.php`, `index.php`, `search.php`, `single.php`, `css/style.css`, `css/widgets.css`, `css/wp.css`, `js/script.js`

### Added
- Sistema de versionado centralizado `AAAA-MM-NN` con archivo `VERSION`, constante `PIRULUG_THEME_VERSION`, visualización de la versión en el pie de página, documentación en `README.md` e historial en `CHANGELOG.md`.
- Contador dinámico de visitas diarias (`pirulug_track_daily_visits` y `pirulug_get_daily_visits`) con reinicio diario por zona horaria de WordPress y filtrado de bots, admin, cron, AJAX y REST.
- Estilos responsivos y compatibles con modo claro/oscuro en `css/wp.css` para citas, bloques de código, tablas, imágenes alineadas, separadores, botones, columnas y videos/embeds.
- Escucha en tiempo real de `prefers-color-scheme` en `js/script.js` cuando el usuario no ha definido un tema manual.

### Changed
- Paleta de variables CSS separada para botones (`--pr-btn-bg`, `--pr-btn-hover`, `--pr-btn-text`), textos secundarios (`--pr-text-muted`), barra superior, código y pie de página, con `color-scheme: light` / `dark`.
- Carga de estilos y scripts en `functions.php` con versionado automático mediante `filemtime()` para evitar caché obsoleta.
- Breakpoints responsivos ampliados (`1200px`, `1023px`, `767px`, `479px`) con pistas `minmax(0, 1fr)` y `min-width: 0` para prevenir desbordamiento horizontal.

### Fixed
- Contraste ilegible en modo oscuro de botones (`pr-theme-toggle-btn`, buscadores, filtros y paginación) al usar `--pr-secondary` como fondo con texto blanco.
- Menú de navegación en móvil que aplicaba el grid de 2 columnas al contenedor `.pr-nav-container` en lugar de `ul.pr-menu`.
- Sidebar izquierdo que mantenía `position: sticky` al apilarse debajo del contenido en tablet y móvil.
- Activación de la clase `.pr-panel-body-filters` en los formularios de filtro de `index.php` y `search.php`, y reemplazo de colores fijos por variables CSS en plantillas.
