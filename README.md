# Pirulug Blog (`wp-theme-pirulug-blog`)

Tema de WordPress con estética retro clásica (inspirado en portales tecnológicos estilo DistroWatch), minimalista y optimizado para blogs personales o sitios de tecnología.

- **Versión actual:** `2026-11-03`
- **Autor:** [Pirulug](https://pirulug.com)
- **Licencia:** [MIT](LICENSE)
- **Text Domain:** `pirulug`

## Características

- **Modo Claro y Oscuro:** Interruptor manual persistido mediante cookie (`pr_theme`) con detección automática de la preferencia del sistema (`prefers-color-scheme`) y soporte de `color-scheme` nativo para controles de formulario.
- **Diseño Responsivo:** Layout adaptable de 3 columnas en portada/búsqueda, 2 columnas en entradas individuales y 1 columna en páginas, con menú y bloques de WordPress adaptados a tablet y móvil.
- **Contador de Visitas Diarias:** Seguimiento dinámico de *Visitas hoy* en la barra superior, reiniciado automáticamente cada día según la zona horaria de WordPress y filtrando tráfico de administración, API y bots comunes.
- **Soporte de Bloques de WordPress:** Estilos integrados para citas (`blockquote`, `pullquote`), bloques de código (`pre`, `code`), tablas con scroll horizontal, imágenes con alineación responsiva, botones, columnas y embeds de video.
- **Personalizador de WordPress (Customizer):** Configuración con vista previa selectiva para biografía, redes sociales, cantidad de categorías en el pie de página, páginas legales y texto de copyright.
- **Widgets:** Área de *Sidebar Derecho* (`sidebar-right`) con estilos retro para buscador, calendario, categorías, archivos y nube de etiquetas.

## Instalación

1. Copia la carpeta `wp-theme-pirulug-blog` dentro de `wp-content/themes/` en tu instalación de WordPress.
2. Ve a **Apariencia → Temas** en el panel de administración de WordPress y activa **Pirulug Blog**.
3. Configura el menú principal en **Apariencia → Menús** (ubicación `Menu Principal`).
4. (Opcional) Agrega widgets en **Apariencia → Widgets → Sidebar Derecho** y personaliza el pie de página en **Apariencia → Personalizar**.

## Estructura del Proyecto

```text
wp-theme-pirulug-blog/
├── css/
│   ├── style.css       # Estilos principales, variables dark/light y media queries
│   ├── widgets.css     # Estilos para widgets del sidebar
│   └── wp.css          # Estilos para bloques y contenido de entradas
├── js/
│   └── script.js       # Cambio de tema dark/light, notificaciones y utilidades UI
├── 404.php             # Plantilla de error 404 estilo terminal
├── comments.php        # Plantilla de comentarios
├── footer.php          # Pie de página con columnas configurables y versión del tema
├── functions.php       # Configuración del tema, assets, contador de visitas y Customizer
├── header.php          # Cabecera, barra superior, buscador y navegación
├── index.php           # Portada y listado de entradas
├── page.php            # Plantilla de páginas estáticas
├── search.php          # Resultados de búsqueda
├── single.php          # Plantilla de entrada individual
├── style.css           # Metadatos del tema WordPress
├── VERSION             # Versión actual centralizada
├── CHANGELOG.md        # Historial de versiones
└── README.md           # Documentación del proyecto
```

## Versionado

Este proyecto utiliza el formato de versionado **`AAAA-MM-NN`**:

- `AAAA`: Año actual.
- `MM`: Mes actual.
- `NN`: Número incremental de cambio dentro del mes (inicia en `01` cada mes).

Consulta el historial completo en [CHANGELOG.md](CHANGELOG.md).
