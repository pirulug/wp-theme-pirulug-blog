---
name: pirulug-publi
description: >-
  Analiza el repositorio actual del workspace para generar la ficha comercial y técnica de publicación en el catálogo de recursos digitales de Pirulug (PIRULUG S.A.C.), guardando el JSON listo para importar en `.publi/resource.json`, o genera notas de lanzamiento de una nueva versión en `.publi/version/{version}.json`. Usar cuando el usuario pida preparar, generar o actualizar `.publi/resource.json`, una ficha de recurso para Pirulug o el JSON de changelog/versión de un proyecto.
---

# Pirulug Resource Publisher (`.publi`)

Genera los archivos JSON de publicación compatibles con el panel de administración de recursos digitales de Pirulug (`PIRULUG S.A.C.`) a partir del análisis real del código fuente del repositorio abierto en el workspace.

## Modos de ejecución

1. **Ficha completa de recurso (por defecto):** Inspecciona el repositorio y guarda `.publi/resource.json`.
2. **Nueva versión / Changelog:** Cuando el usuario indique publicar una nueva versión, release o changelog, inspecciona `CHANGELOG.md` y/o el historial de Git y guarda `.publi/version/{version}.json`.

## Modo 1: Ficha completa de recurso (`.publi/resource.json`)

### Paso 1: Inspección obligatoria del repositorio

Antes de redactar cualquier campo, inspeccionar los archivos reales del proyecto:

1. Estructura de carpetas y archivos raíz (`README.md`, `LICENSE`, `composer.json`, `package.json`, `Cargo.toml`, `pyproject.toml`, etc.).
2. Rutas, controladores, modelos, migraciones, vistas, componentes y archivos de configuración para identificar módulos y funcionalidades reales.
3. Requisitos técnicos reales (versiones de PHP, Node.js, Composer, base de datos, extensiones, etc.), licencia, stack tecnológico, tipos de archivo incluidos y si cuenta con documentación.
4. No inventar características, módulos, versiones ni tecnologías que no existan realmente en el código fuente.

### Paso 2: Enfoque y modalidad de precio

Respetar las preferencias que indique el usuario (si no especifica, usar los valores por defecto):

* **Enfoque de redacción (por defecto equilibrado):**
  * `equilibrado`: Equilibrado entre claridad técnica y propuesta de valor comercial.
  * `dev`: Directo y técnico, pensado para desarrolladores que evaluarán arquitectura, stack y código fuente.
  * `negocio`: Claro, enfocado en beneficios operativos, facilidad de uso y resultados para negocios.
* **Modalidad de precio (por defecto automático):**
  * `auto`: Inferir `is_free` según la licencia y naturaleza del repositorio (open source/MIT suele ser `true`; software comercial propietario, `false`).
  * `free`: `is_free: true`, `price: null`, `sale_price: null`.
  * `paid`: `is_free: false` y sugerir un `price` razonable en soles peruanos (S/) o usar el indicado por el usuario.

### Paso 3: Catálogo de referencia de Pirulug

Si algún tipo, categoría, tecnología o extensión no encaja exactamente con los valores existentes, proponer un nuevo slug y su nombre legible; el panel de Pirulug los creará y seleccionará automáticamente al importar el JSON.

* **Claves existentes para `type`:**
  * `"theme"`: Theme
  * `"template"`: Template
  * `"sistema"`: Sistema
  * `"diseno"`: Diseño
  * `"recurso"`: Recurso & Tool
* **Claves de referencia para `template_category` según `type`:**
  * Para `"theme"`: `"admin-dashboard"`, `"landing-pages"`, `"business-corporate"`, `"portfolio-resume"`, `"blog"`
  * Para `"template"`: `"admin-dashboard"`, `"landing-pages-headers"`, `"general-page-layouts"`, `"navigation-layouts"`, `"ecommerce"`, `"blog"`
  * Para `"recurso"`: `"snippets"`, `"knowledge-base"`, `"resources-list"`, `"guides"`, `"tools"`, `"plugins"`
* **Claves de referencia para `files_included_items`:**
  `PHP`, `Blade`, `HTML`, `CSS`, `SCSS`, `JS`, `TS`, `SQL`, `JSON`, `FIG`, `PSD`, `AI`, `SVG`, `PDF`, `Docs` (se pueden añadir extensiones/tipos reales adicionales presentes en el proyecto).
* **Tecnologías (`tech_stack_items`):** Listar los nombres reales de frameworks, librerías, lenguajes y motores de base de datos detectados (ej. `Laravel`, `Tailwind CSS`, `MySQL`, `Vite`, `JavaScript`).

### Paso 4: Reglas de redacción y formato

* Redactar en español claro, persuasivo y profesional.
* No usar emojis ni separadores horizontales (`---`).
* **`description`:** Descripción general en Markdown limpio (`##`, `###`, listas; sin `#` H1) orientada a vender el recurso: qué problema resuelve, beneficios clave, módulos principales y para quién es ideal. **NO incluir** sección de "Instalación rápida", comandos de consola ni guías técnicas de instalación (eso corresponde a la documentación del proyecto).
* **`features`:** Array de **máximo 6 características** (4 a 6 elementos). Cada elemento debe ser una sola frase breve y clara (máx. 90 caracteres), **sin saltos de línea internos ni viñetas**, ya que cada línea se renderiza como una tarjeta individual en el catálogo.
* **`requirements`:** Array de **máximo 6 requisitos técnicos** reales y concretos. Cada elemento debe ser una sola línea corta (ej. `"PHP 8.3 o superior"`, `"MySQL 8.0 / MariaDB 10.6+"`), **sin saltos de línea internos ni viñetas**.

### Paso 5: Esquema JSON y guardado

1. Crear la carpeta `.publi/` en la raíz del proyecto si no existe.
2. Guardar el archivo `.publi/resource.json` en UTF-8 con indentación de 2 espacios.
3. Validar que el JSON sea estrictamente válido (sin comas colgantes ni saltos de línea sin escapar dentro de strings).
4. Mostrar también en la respuesta final el bloque JSON válido completo con exactamente estas claves:

```json
{
  "title": "Nombre comercial y claro del recurso (máx. 200 caracteres)",
  "type": "clave_de_type_existente_o_nuevo_slug",
  "type_name": "Nombre legible del tipo (ej. Templates, Sistemas, Plugins)",
  "template_category": "clave_de_categoria_existente_o_nuevo_slug",
  "template_category_name": "Nombre legible de la categoría según el tipo (ej. Admin & Dashboard, Facturación SUNAT)",
  "slug": "url-amigable-en-minusculas-con-guiones",
  "short_description": "Resumen atractivo para la tarjeta del catálogo (máx. 300 caracteres)",
  "description": "## Descripción general\n\nDescripción comercial y general en Markdown explicando el valor del recurso, sin pasos de instalación...",
  "features": [
    "Característica clave 1 en una sola línea breve",
    "Característica clave 2 en una sola línea breve",
    "Característica clave 3 en una sola línea breve",
    "Característica clave 4 en una sola línea breve",
    "Característica clave 5 en una sola línea breve",
    "Característica clave 6 en una sola línea breve"
  ],
  "requirements": [
    "PHP 8.3 o superior",
    "MySQL 8.0 / MariaDB 10.6+",
    "Composer 2.x",
    "Node.js 20+ y NPM"
  ],
  "tech_stack_items": ["Laravel", "Tailwind CSS"],
  "files_included_items": ["PHP", "Blade", "CSS", "JS"],
  "files_included_custom": "Otros archivos relevantes separados por coma o vacío",
  "version": "1.0",
  "license": "MIT o Uso comercial (1 proyecto)",
  "support_info": "Documentación incluida / Comunidad o 6 Meses",
  "has_documentation": true,
  "is_free": true,
  "price": null,
  "sale_price": null,
  "demo_url": "",
  "github_url": "",
  "meta_title": "Meta título SEO optimizado (50-60 caracteres, máx. 160)",
  "meta_description": "Meta descripción SEO persuasiva (140-160 caracteres, máx. 255)",
  "cover_image_alt": "Texto alternativo descriptivo para la captura principal (máx. 200 caracteres)"
}
```

## Modo 2: Nueva versión / Changelog (`.publi/version/{version}.json`)

Cuando el usuario solicite preparar una nueva versión o changelog de un recurso:

1. Revisar `CHANGELOG.md` (o `RELEASES.md`), `package.json`/`composer.json` y el historial de Git (`git log` / `git tag`) para extraer únicamente cambios reales posteriores a la versión anterior publicada.
2. Detectar el número de versión sin prefijo `"v"` (ej. `"2.1.0"`), salvo que el usuario indique una versión objetivo explícita.
3. Redactar `changelog` en español limpio, sin emojis ni `---`, agrupado solo en las secciones que apliquen (`### Novedades`, `### Mejoras`, `### Correcciones`, `### Cambios técnicos`) con viñetas (`- `).
4. Crear `.publi/version/` si no existe y guardar el archivo en `.publi/version/{version}.json` (UTF-8, 2 espacios), validando que sea JSON válido, y mostrar el bloque completo en la respuesta:

```json
{
  "version": "2.1.0",
  "title": "Nombre del recurso - v2.1.0: Resumen corto del lanzamiento",
  "released_at": "YYYY-MM-DDTHH:MM o vacío para usar la fecha actual",
  "external_download_url": "URL del release si existe o vacío",
  "changelog": "### Novedades\n- Cambio real 1\n\n### Correcciones\n- Corrección real 1"
}
```
