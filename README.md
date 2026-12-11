# Cerrajeros Majadahonda · Tema WordPress FSE

Tema de bloques (Full Site Editing, `theme.json` v3) para **cerrajerosmajadahonda.co**: SEO local para Majadahonda (28220 · 28221 · 28222), 7 páginas, mapa SVG de 15 zonas en 4 sectores, Schema `@graph` propio y WPO sin dependencias (sin jQuery, sin librerías JS, sin Google Fonts).

La especificación completa del proyecto está en [`CLAUDE.md`](CLAUDE.md).

## Requisitos

- WordPress 6.5 o superior (probado en una build de desarrollo de 6.7 con SQLite) · PHP 7.4 o superior.
- Ajustes › Generales: idioma **Español** y título del sitio **Cerrajeros Majadahonda**.

## Instalación

1. Genera el ZIP limpio del tema (sin `tools/`, `CLAUDE.md` ni este README, gracias a `.gitattributes`):

   ```bash
   git archive --format=zip --prefix=cerrajeros-majadahonda/ -o cerrajeros-majadahonda.zip HEAD
   ```

2. Apariencia › Temas › Añadir › Subir tema → activar.
3. Al activarlo (y solo con un usuario administrador) el tema:
   - crea las 7 páginas si no existen (`/`, `/apertura-de-puertas/`, `/cambio-de-cerradura/`, `/instalacion-de-cerrojo/`, `/cierres-metalicos/`, `/quienes-somos/`, `/contacto/`);
   - fija la página «Inicio» como portada estática **solo si aún no hay una portada estática**, y los enlaces permanentes `/%postname%/` **solo si estaban sin configurar**;
   - rellena el H1, el Title SEO y la Meta Description de cada página **solo si están vacíos** (nunca sobrescribe lo que ya hayas escrito).
4. Borra el contenido de ejemplo de WordPress («Hola mundo», «Página de ejemplo») para que no aparezca en el sitemap.

## Qué se edita y dónde

| Qué | Dónde |
| --- | --- |
| H1 «cinta superior» de cada página | Metabox **Encabezado H1 (Cinta Superior)** (meta `_cmj_custom_h1`, también en la REST API). Vacío = título de la página. |
| Title SEO y Meta Description | Metabox **SEO de la página** (solo sin plugin SEO; con Yoast / Rank Math / The SEO Framework los gestiona el plugin). Vacío = valor optimizado por defecto. |
| Teléfono, zonas, sectores, distancias, tabla diagnóstica, FAQ, titles por defecto | `inc/data.php` (fuente única: lo leen las plantillas, el NAP y el Schema). |
| Textos de cada página | `patterns/*.php` (o desde el Editor del sitio). Cada plantilla tiene además un bloque «Contenido» para añadir texto libre desde el editor de la página. |
| Bloques propios | `H1 · Cinta superior`, `Navegación principal`, `Migas de pan`, `Preguntas frecuentes`, `Otros servicios` (categoría *Cerrajeros Majadahonda*). |
| Shortcodes | `[cmj_page_h1]`, `[cmj_breadcrumbs]`, `[cmj_faq set="home"]`. |

**Páginas legales**: el pie enlaza a `#` mientras no existan. Si creas páginas con los slugs `aviso-legal`, `politica-de-privacidad` y `politica-de-cookies`, el pie las enlaza solo, llevan `noindex, follow` y quedan fuera del sitemap.

## Ilustraciones

Las ilustraciones de `assets/img/` son las **definitivas** del cliente: el cordero negro con gafas de sol, chaleco verde y botas rojas. Se prepararon con:

```bash
python3 tools/art/compose-final.py CARPETA_CON_LOS_PNG
```

El script reconoce cada PNG entregado por el identificador final de su nombre y lo asigna a su hueco del tema (la tabla está al principio del script). Después detecta la figura, recorta el aire sobrante y ajusta cada imagen a la proporción de su hueco: 1:1 en hero, Quiénes Somos, Contacto y 404; 4:3 en las tarjetas de servicio; 6:5 en la franja de urgencia. Si falta ancho, prolonga el fondo crema con su misma textura. También compone la viñeta panorámica de la cobertura (tríptico plaza · estación · zona comercial) y la imagen social `og-cerrajeros-majadahonda.jpg`.

Además de las 9 ilustraciones de la guía de `CLAUDE.md` §6 hay tres escenas del cordero al teléfono:

| Archivo | Dónde sale |
| --- | --- |
| `quienes-somos-telefono.webp` | Quiénes Somos, sección «Atención directa, sin intermediarios» |
| `contacto-cordero-telefono.webp` | Contacto, junto al teléfono y el horario |
| `error-404-cordero-movil.webp` | Página 404 (es su imagen de cabecera y la que se precarga) |

Para sustituir una ilustración suelta, con el nombre exacto de la guía de `CLAUDE.md` §6 o de la tabla anterior:

```bash
python3 tools/optimize-images.py ~/Descargas/IMG_0001.png hero-cordero-cerrajero
```

Genera `nombre.webp` (≤ 1200 px, calidad 85) más las variantes `-800`, `-640` y `-480`, y borra las variantes antiguas de ese nombre. El tema lee el ancho y el alto reales del fichero, así que `width`/`height`, `srcset` y el preload del LCP se actualizan solos. Necesita Python 3 con Pillow (`pip install pillow`); `compose-final.py` necesita además NumPy y fontTools.

El isotipo (cabeza del cordero con gafas) es un SVG dibujado a mano. Aparece en tres sitios:

- *inline* en el menú y el pie, en `cmj_logo_svg()` de `inc/setup.php`;
- en `assets/img/favicon.svg`;
- en `tools/art/generate.py`, que produce el logo del Schema y el `apple-touch-icon`:

```bash
python3 tools/art/generate.py && node tools/render-art.cjs && python3 tools/optimize-images.py --brand
```

Otros recursos: `og-cerrajeros-majadahonda.jpg` (1200×630, imagen social por defecto si la página no tiene imagen destacada), `logo-cerrajeros-majadahonda.png` (Schema), `favicon.svg` y `apple-touch-icon.png` (se usan solo si no hay «Icono del sitio» en el Personalizador).

## CSS

- `assets/css/src/critical.css` → `assets/css/critical.min.css`: se imprime *inline* en `<head>` (primer pantallazo).
- `assets/css/src/main.css` → `assets/css/main.css`: carga asíncrona, **límite 8.000 bytes** (el build falla si se supera).

```bash
cd tools && npm install && npm run css
```

## Producción (servidor)

El tema no puede configurar el servidor. Para mantener los resultados de rendimiento en producción activa **compresión** (gzip o Brotli) para HTML/CSS/SVG y **caché larga** para los recursos versionados del tema. Ejemplo para Apache (`.htaccess` de la raíz):

```apache
<IfModule mod_deflate.c>
  AddOutputFilterByType DEFLATE text/html text/css application/javascript image/svg+xml application/xml
</IfModule>
<IfModule mod_expires.c>
  ExpiresActive On
  ExpiresByType font/woff2 "access plus 1 year"
  ExpiresByType image/webp "access plus 1 year"
  ExpiresByType text/css "access plus 1 year"
  ExpiresByType image/svg+xml "access plus 1 year"
</IfModule>
```

En Nginx o en hostings gestionados suele activarse desde el panel. Las URLs de CSS llevan `?ver=` con la fecha de modificación del fichero, así que la caché larga es segura.

## Compatibilidad con plugins SEO

Si detecta Yoast SEO, Rank Math o The SEO Framework, el tema deja de imprimir title, description, canonical, Open Graph, Twitter Cards y el Schema `WebSite`/`WebPage`/`BreadcrumbList`, y mantiene solo el Schema local (`Locksmith` + `City` + `Service`) y el `FAQPage` de las preguntas mostradas en la página.

## Estructura

```
theme.json · style.css · functions.php · screenshot.jpg
inc/        data.php (datos) · setup.php (assets/WPO) · blocks.php · components.php
            meta.php (metaboxes) · seo.php (metas/robots/sitemaps) · schema.php · activation.php
templates/  front-page · page-{servicio} · page · single · index · 404
parts/      header · footer
patterns/   secciones de la home, páginas, NAP sincronizado (nap-contacto), pie, 404
assets/     css/ · js/editor.js · fonts/ (Fraunces + Atkinson Hyperlegible, OFL) · img/
tools/      build de CSS, optimización de imágenes, composición de las ilustraciones finales e isotipo
```

Tipografías: Fraunces (subconjunto latino, pesos 600–700) y Atkinson Hyperlegible (400 y 700), ambas con licencia SIL Open Font License (`assets/fonts/OFL-*.txt`).

Desarrollado por [Diània](https://www.diania.dev/).
