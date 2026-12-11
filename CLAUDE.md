# CLAUDE.md — Cerrajeros Majadahonda (cerrajerosmajadahonda.co · Tema WordPress FSE · UltraSEO Local + WPO 100/100)

## 1. Identidad del Proyecto y Datos de Negocio

* **Dominio:** `https://cerrajerosmajadahonda.co/`

* **Nombre comercial:** Cerrajeros Majadahonda

* **Teléfono principal (único, sin espacios en `tel:`):** `912 908 972` (`href="tel:+34912908972"`)

* **Contexto local y gentilicio:** Municipio de Majadahonda (Comunidad de Madrid · 73.625 habitantes, INE 2025 · gentilicio: *majariego / majariega*). Códigos postales: `28220`, `28221` y `28222`.

* **Ámbito geográfico y estrategia de concentración:** Cobertura integral en las **15 zonas y urbanizaciones de Majadahonda**, integradas semánticamente y visualmente dentro de la Home (sin crear subpáginas de zonas sin demanda de búsqueda) para concentrar toda la autoridad SEO en las búsquedas principales del municipio y sus 4 servicios clave.

* **Política de precios:** **PROHIBIDO** mostrar precios, tarifas orientativas o "desde X€" en ninguna página ni en el Schema JSON-LD.

* **Consistencia NAP (Patrón Sincronizado FSE):** Crear un patrón sincronizado (`/patterns/nap-contacto.php`) con los datos exactos de negocio, teléfono `912 908 972`, disponibilidad 24h y cobertura en todo Majadahonda (`28220`, `28221`, `28222`) para reutilizarlo de forma idéntica en Contacto, Footer y bloques de urgencia.

* **Créditos y legales en el Footer:**

  * Enlaces legales vacíos/placeholder en el footer: `Aviso Legal` (`href="#"`), `Política de Privacidad` (`href="#"`), `Política de Cookies` (`href="#"`). Si se crean estas páginas en WordPress vacías o provisionales, deben llevar automáticamente `noindex, follow` y quedar excluidas del sitemap.

  * Firma obligatoria en el pie de página: `Desarrollado por <a href="https://www.diania.dev/" target="_blank" rel="noopener">Diània</a>`.

## 2. Arquitectura Web y Estrategia de Contenidos (7 Páginas)

Arquitectura limpia y sin *thin content*, concentrando la fuerza de rastreo y autoridad en la Home y los 4 servicios principales:

* **Home (`/`):** Optimizada para **"Cerrajeros Majadahonda"**, **"Cerrajeros en Majadahonda 24 horas"** y **"Cerrajería Majadahonda"**, integrando un **mapa esquemático SVG interactivo**, el **directori de las 15 zonas agrupadas en 4 sectores** y una **tabla diagnóstica local** por tipo de puerta, zona y avería habitual.

* **4 Páginas de Servicios:**

  1. `/apertura-de-puertas/` — Apertura de Puertas en Majadahonda (sin daños en pisos, adosados y chalés con puertas blindadas o acorazadas).

  2. `/cambio-de-cerradura/` — Cambio de Cerraduras y Bombines Antibumping en Majadahonda.

  3. `/instalacion-de-cerrojo/` — Instalación de Cerrojos de Seguridad (FAC, Lince) en Majadahonda (especial refuerzo para chalés y bajos).

  4. `/cierres-metalicos/` — Reparación y Apertura de Cierres Metálicos, Persianas de Comercio y Puertas de Garaje en Majadahonda (enfoque en ejes comerciales de Gran Vía, Casco Antiguo y El Carralero, captando también búsquedas afines de carpintería metálica y ajuste de puertas).

* **2 Páginas Corporativas:**
  5. `/quienes-somos/` — Equipo local de cerrajeros en Majadahonda, oficio artesanal y atención directa sin intermediarios.
  6. `/contacto/` — Asistencia urgente 24h en todo Majadahonda (`28220`, `28221`, `28222`).

### Datos Semánticos de las 15 Zonas de Majadahonda (Organizados en 4 Sectores para la Home y Schema `areaServed`)

Estos datos reales nutren tanto el mapa interactivo como las tarjetas de sector en la Home para aportar máxima relevancia geográfica y contextual:

#### Sector 1: Centro y Eje Histórico (`28220` · `28221`)
1. **Casco Antiguo y Plaza Mayor:** Calle peatonal, Iglesia de Santa Catalina, Calle del Cristo, comercios tradicionales y edificios clásicos (0 m a Plaza Mayor · 2,2 km a Estación).
2. **Gran Vía y Plaza de Colón:** Eje comercial y de restauración, Avenida de España, Casa de la Cultura y pisos residenciales (400 m a Plaza Mayor · 2,0 km a Estación).
3. **Cerro del Aire y Las Norias:** Entorno del Auditorio, biblioteca, centro de salud y urbanizaciones próximas a Carretera del Plantío (800 m a Plaza Mayor · 1,4 km a Estación).
4. **La Granadilla y Cerro de la Mina:** Zona residencial familiar con polideportivos, parques y colegios (650 m a Plaza Mayor · 2,8 km a Estación).

#### Sector 2: Eje Estación y Monte del Pilar (`28220` · `28221`)
5. **La Sacedilla y La Estación:** Entorno de la Estación de Cercanías de Majadahonda, pinares y urbanizaciones (2,3 km a Plaza Mayor · 100 m a Estación).
6. **El Tejar:** Chalés adosados y bloques bajos en el límite con Las Rozas (1,7 km a Plaza Mayor · 650 m a Estación).
7. **Pinar del Plantío:** Chalés independientes entre pinos junto al Monte del Pilar y Carretera del Plantío (2,6 km a Plaza Mayor · 2,3 km a Estación).
8. **Entorno Monte del Pilar:** Urbanizaciones y accesos perimetrales del bosque protegido de 243 hectáreas (3,0 km a Plaza Mayor · 1,3 km a Estación).

#### Sector 3: Norte y Urbanizaciones (`28220` · `28222`)
9. **Valle del Arcipreste:** Barrio residencial tranquilo articulado en torno al parque con pista de atletismo (950 m a Plaza Mayor · 3,0 km a Estación).
10. **Avenida de Guadarrama y Huerta Vieja:** Eje norte junto al Centro Deportivo Huerta Vieja y Polideportivo Príncipe Felipe (950 m a Plaza Mayor · 2,6 km a Estación).
11. **Coto Blanco y Cerro del Espino:** Viviendas junto al Gran Parque Felipe VI y Estadio Cerro del Espino (1,7 km a Plaza Mayor · 2,0 km a Estación).
12. **Gran Plaza 2 y Zona Norte:** Nuevas promociones residenciales y entorno comercial Gran Plaza 2 junto a Las Rozas (3,0 km a Plaza Mayor · 4,8 km a Estación).

#### Sector 4: Sur y Eje Comercial (`28220` · `28222`)
13. **El Carralero:** Gran eje comercial y empresarial con Centro Oeste, Equinoccio, Milenium y Palacio de Hielo (2,0 km a Plaza Mayor · 3,0 km a Estación).
14. **Valle de la Oliva y Puerta de Hierro:** Entorno del Hospital Universitario Puerta de Hierro, polideportivo y urbanizaciones nuevas (2,7 km a Plaza Mayor · 3,5 km a Estación).
15. **Los Satélites y Roza Martín:** Urbanizaciones residenciales y chalés al oeste del municipio rodeados de campo (3,4 km a Plaza Mayor · 5,4 km a Estación).

## 3. Identidad Visual: Ilustración Editorial Cálida + Mascota «Cordero Maestro Cerrajero»

Estética completamente diferenciada de las webs genéricas del sector: **ilustración editorial limpia con trazo de tinta orgánica (`#18261E`) y rellenos planos texturizados** sobre fondo crema cálido (`#FAF7F2`), protagonizada por un **cordero maestro cerrajero** (guiño simpático al carácter majariego y al entorno natural del Monte del Pilar) con chaleco verde pino, cinturón de herramientas y llave maestra de latón.

### Paleta Cromática (`theme.json` y CSS Custom Properties)

* `--wp--preset--color--pine` (`#143D2B`): Verde pino profundo del Monte del Pilar (color primario de marca, cabecera de navegación, bloques de confianza y footer).

* `--wp--preset--color--brass` (`#E5A93C`): Latón dorado cálido (cinta superior `H1`, insignias 24h y detalles metálicos de las ilustraciones).

* `--wp--preset--color--terracotta` (`#D94E34`): Terracota / teja majariega intensa (botones CTA principales de llamada urgente `912 908 972` con alto contraste AA/AAA).

* `--wp--preset--color--parchment` (`#FAF7F2`): Pergamino crema suave (fondo general de página, aporta calidez y cero fatiga visual).

* `--wp--preset--color--surface` (`#FFFFFF`): Blanco puro (tarjetas de servicios, tabla diagnóstica de zonas y paneles de contenido).

* `--wp--preset--color--forest-ink` (`#18261E`): Tinta bosque oscuro (tipografía principal y filetes estructurales nítidos de `1.5px`).

### Tipografías (100% Locales en `/assets/fonts/*.woff2`)

Se evitan deliberadamente las tipografías genéricas habituales de IA (`Inter`, `Poppins`, `Roboto`, `Space Grotesk`) en favor de una pareja editorial de altísima personalidad y legibilidad:

* **Titulares y Teléfono:** `Fraunces` (Variable / SemiBold `600`, Bold `700`) — Serifa contemporánea cálida y con carácter artesanal que encaja con la ilustración editorial.

* **Cuerpo de texto y UI:** `Atkinson Hyperlegible` (Regular `400`, Bold `700`) — Diseñada para máxima claridad y diferenciación instantánea de números de teléfono y textos en móvil.

* **PROHIBIDO** cargar Google Fonts externos. Precargar las fuentes críticas en `<head>`.

## 4. Arquitectura WordPress FSE, `H1` Cinta Superior, Estructura Renovada y WPO 100/100

* **Regla Crítica DOM / UltraSEO (`H1` Cinta Superior inmediato tras `<body>` y editable en WP Admin):**

  * En el código HTML generado (DOM), el único `<h1>` de cada página **DEBE aparecer lo más arriba posible inmediatamente después de la apertura de `<body>`**, antes de cualquier menú, logotipo o enlace de navegación.

  * **Diseño visual tipo «Cinta de Anuncio Superior»:** Estilizar este `<h1>` como una barra superior elegante a sangre completa en color Latón Cálido (`--brass` `#E5A93C`) con texto en Tinta Bosque (`#18261E`), filete inferior de `1.5px solid #18261E` y un punto verde de disponibilidad inmediata, integrándose de forma natural como cabecera informativa superior sin sacrificar la máxima prioridad semántica en el DOM.

  * **Editable desde Administración:** Registrar en `functions.php` un metabox nativo en el editor de Páginas (`Encabezado H1 (Cinta Superior)`, meta key `_cmj_custom_h1`, expuesto en REST API `show_in_rest => true`) + bloque dinámico/shortcode `[cmj_page_h1]`. Si `_cmj_custom_h1` tiene contenido, imprime ese texto en el `<h1>`; si está vacío, usa el título de la página (`get_the_title()`).

  * Justo debajo del `<h1>` en el DOM se renderiza la **barra de navegación estructural** en Verde Pino (`#143D2B`) con el isotipo SVG del cordero/llave en `<span>`/`<a>` (nunca `<h1>`), enlaces directos limpios (*Inicio, Servicios ▾, Quiénes Somos, Contacto*) y botón de llamada Terracota `912 908 972`.

* **Nueva Estructura de Secciones de la Home (Diferenciada de webs anteriores):**

  1. **Cinta Superior `<h1>` + Barra de Navegación Verde Pino.**

  2. **Hero Editorial Split 55/45:** Izquierda con etiqueta de localidad (`Majadahonda · 28220–28222`), titular de apoyo (`<h2>`), párrafo directo, botón de llamada Terracota y tira de 3 métricas reales (`Llegada ~20 min · Todo Majadahonda · Aperturas sin daños`); derecha con la ilustración principal del **cordero maestro cerrajero** (`hero-cordero-cerrajero.webp`) enmarcada en tarjeta crema con filete fino.

  3. **Grid Escalonado de 4 Servicios (2x2 Asimétrico):** Tarjetas con fondo `#FFFFFF`, filete `1.5px solid #18261E`, sombra dura sutil (`4px 4px 0 #18261E`) e ilustración editorial de cada especialidad, enlazando a las 4 páginas de servicio.

  4. **Bloque Estrella de Cobertura Local en Majadahonda (Mapa Esquemático SVG + 15 Zonas + Tabla Diagnóstica):**

     * **Prohibido usar `<iframe>` de Google Maps** (penaliza WPO). En su lugar, implementar un **mapa esquemático SVG ligero (< 4 KB inline)** dibujado con estética editorial: silueta del término de Majadahonda, masa forestal verde del *Monte del Pilar*, ejes viales principales (*Gran Vía*, *Avenida de España*, *Carretera del Plantío*, *M-503*), traza de la estación de *Cercanías* y **4 chinchetas interactivas en color Terracota** correspondientes a los 4 sectores geográficos, acompañadas de la viñeta ilustrada `mapa-zonas-majadahonda.webp`.

     * **Selector / Directorio de los 4 Sectores (100 % rastreable en el DOM):** Mediante controles nativos sin dependencias pesadas (pestañas CSS `:checked` / `<details>` abiertos o botones ligeros que resaltan la tarjeta activa sin ocultar el contenido a Googlebot), mostrar las **4 fichas de sector** con las **15 zonas**, sus códigos postales (`28220`, `28221`, `28222`), distancias reales a Plaza Mayor / Estación y puntos de referencia locales.

     * **Tabla Diagnóstica Local (`Tipo de puerta | Zona habitual | Problema frecuente | Qué conviene revisar`):** Tabla responsive limpia debajo del mapa que cruza casuística real del municipio con enlaces contextuales a los 4 servicios:
       * *Puerta de chalet independiente* — **Entorno del Monte del Pilar y Pinar del Plantío** — Desgaste por intemperie y desajustes en cierres multipunto — Revisar estado del cilindro, escudo protector e [instalación de cerrojo](/instalacion-de-cerrojo/).
       * *Puerta de piso residencial* — **Zona de Avenida de España, Gran Vía y Valle del Arcipreste** — Cilindros antiguos vulnerables o llaves olvidadas dentro — Valorar [cambio de cerradura](/cambio-de-cerradura/) con bombín antibumping o [apertura sin daños](/apertura-de-puertas/).
       * *Puerta de portal comunitario* — **Carretera del Plantío, La Sacedilla y El Tejar** — Desgaste del resbalón y averías por tránsito continuo — Revisar ajuste del muelle cierra-puertas y cerradura eléctrica.
       * *Cierre de local comercial o nave* — **Entorno de Gran Vía y El Carralero** — Bloqueos en candados de suelo, lamas o ejes enrollables — Reparación urgente o apertura de [cierres metálicos](/cierres-metalicos/).
       * *Puerta de cristal de negocio u oficina* — **Calle del Cristo y Casco Antiguo** — Desajustes en el marco o fallo en cerraduras de perfil estrecho — Comprobar compatibilidad del bombín y punto de anclaje.

  5. **Franja de Urgencia 24h con Segunda Ilustración del Cordero** (`urgencia-cordero-puerta.webp`) + **Preguntas Frecuentes (`<details>` nativo)** con Schema `FAQPage`.

* **Jerarquía Estricta de Encabezados Semánticos (`H1` - `H3`):**

  * **PROHIBIDO** usar `<h3>` o `<h4>` para elementos decorativos, títulos de tarjetas genéricas, números de paso sin valor SEO, textos de widgets o columnas del footer.

  * Para todo elemento visual no semántico usar `<span class="card-title">`, `<p class="eyebrow">` o `<div class="footer-heading">` estilizados por CSS.

  * Reservar `<h2>` y `<h3>` **exclusivamente** para encabezados con peso semántico y palabras clave reales del servicio o del municipio.

* **Breadcrumbs Visuales (`[cmj_breadcrumbs]`):** Migas de pan HTML limpias en páginas interiores (`Inicio › Apertura de Puertas`), sincronizadas con `BreadcrumbList` en JSON-LD.

* **Plantilla `/templates/404.html` de Urgencias:** Pantalla limpia con la ilustración del cordero cerrajero, botón de llamada urgente al `912 908 972` en Terracota y accesos directos a los 4 servicios y zonas de Majadahonda.

* **Barra Fija Inferior Móvil (Sticky Bottom CTA):** En `< 768px`, barra fija inferior (`position: fixed; bottom: 0; z-index: 999`) en color Terracota `#D94E34` con enlace directo `href="tel:+34912908972"` («Urgencias Majadahonda 24h · 912 908 972»).

* **WPO 100/100:** Tema FSE puro (`theme.json` v3), sin jQuery, sin Elementor, sin librerías JS externas. Un único `assets/css/main.css` minificado (< 8 KB) + Critical CSS inline en `<head>`. Imágenes `.webp` con `width` y `height` explícitos, `loading="eager" fetchpriority="high"` solo en el Hero de cada página y `loading="lazy" decoding="async"` en el resto.

## 5. Compatibilidad con Plugins SEO, Indexación, Open Graph y Schema JSON-LD

* **Compatibilidad nativa con Yoast SEO (Free/Premium), Rank Math y The SEO Framework:**

  * Detectar automáticamente si alguno está activo (`defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('THE_SEO_FRAMEWORK_PRESENT')`) y delegar `<title>`, `<meta name="description">`, `<link rel="canonical">`, Open Graph (`og:*`), Twitter Cards (`twitter:*`) y el Schema base para evitar duplicidades.

* **Higiene de Indexación y Sitemaps Nativos:**

  * Inyectar `<meta name="robots" content="noindex, follow">` en páginas legales vacías/provisionales (`aviso-legal`, `politica-de-privacidad`, `politica-de-cookies`) y en `is_search()`, excluyéndolas de `wp_sitemaps_posts_query_args`.

  * Desactivar proveedores innecesarios del sitemap nativo (`users`, taxonomías vacías) mediante `wp_sitemaps_add_provider`.

* **Fallback SEO + Social + Schema `@graph` nativo (cuando no hay plugin SEO activo):**

  * Metaboxes nativos en cada página para editar `Title SEO` y `Meta Description`.

  * Salida completa de `description`, `canonical`, Open Graph (`og:locale`, `og:type`, `og:title`, `og:description`, `og:url`, `og:site_name`, `article:modified_time`, `og:image`, dimensiones y tipo) y Twitter Cards (`summary_large_image`).

  * Grafo JSON-LD `@graph` unificado conectando mediante `@id`: `Locksmith` (`Cerrajeros Majadahonda`, `telephone: "+34912908972"`, horario `24/7`, `areaServed` con Majadahonda, sus 15 zonas nombradas como entidades geográficas/lugares y códigos postales `28220`, `28221`, `28222`, y `hasOfferCatalog` sin precios), `WebSite`, `WebPage`, `ImageObject`, `BreadcrumbList` y `FAQPage`.

### Tabla de Titles y Meta Descriptions Optimizados para CTR (Máx. 60 / 155 caracteres)

| Ruta | Title SEO | Meta Description | 
| ----- | ----- | ----- | 
| `/` | `Cerrajeros Majadahonda 24h · Urgencias · 912 908 972` | `Cerrajeros en Majadahonda disponibles 24 horas. Llegamos en 20 minutos a cualquier zona del municipio para aperturas sin daños: 912 908 972.` | 
| `/apertura-de-puertas/` | `Apertura de Puertas en Majadahonda 24h · 912 908 972` | `¿Te has dejado las llaves dentro? Apertura de puertas urgente en Majadahonda sin romper la cerradura en pisos y chalés: 912 908 972.` | 
| `/cambio-de-cerradura/` | `Cambio de Cerraduras en Majadahonda · 912 908 972` | `Sustitución de cerraduras y bombines antibumping de alta seguridad en Majadahonda. Instalación inmediata en viviendas y negocios: 912 908 972.` | 
| `/instalacion-de-cerrojo/` | `Instalación de Cerrojos en Majadahonda · 912 908 972` | `Refuerza la seguridad de tu vivienda con cerrojos FAC y Lince en Majadahonda. Instalación limpia y garantizada 24h: 912 908 972.` | 
| `/cierres-metalicos/` | `Cierres Metálicos en Majadahonda 24h · 912 908 972` | `Apertura y reparación de cierres metálicos, persianas de comercio y puertas de garaje en Gran Vía, Casco Antiguo y El Carralero: 912 908 972.` | 
| `/quienes-somos/` | `Quiénes Somos · Cerrajeros Majadahonda · 912 908 972` | `Conoce a nuestro equipo de maestros cerrajeros en Majadahonda. Trato directo, oficio local y asistencia rápida 24h: 912 908 972.` | 
| `/contacto/` | `Contacto Cerrajeros Majadahonda 24 Horas · 912 908 972` | `Contacta con Cerrajeros Majadahonda las 24 horas, festivos incluidos. Llegada rápida en menos de 20 minutos: 912 908 972.` | 

## 6. Gestión e Identificación Visual de las Ilustraciones Editoriales (9 Archivos)

Al prescindir de subpáginas de barrios, el paquete visual se optimiza a **9 ilustraciones editoriales** en estilo dibujo limpio con tinta bosque (`#18261E`) y paleta de marca (verde pino `#143D2B`, latón `#E5A93C` y terracota `#D94E34`) sobre fondo crema `#FAF7F2` o blanco `#FFFFFF`. Cuando se entreguen sin renombrar:

1. Inspeccionar visualmente cada imagen e identificarla según la guía inferior.

2. Convertirla a `.webp` optimizado (calidad 85, ancho máximo `1200px`), guardarla en `/assets/img/` con su **nombre exacto** y enlazarla en sus plantillas correspondientes con `alt` descriptivo natural y atributos `width`/`height` explícitos.

### Guía de Identificación Visual para Renombrar Cada Archivo

1. **`hero-cordero-cerrajero.webp`** (Hero de la Home `/`):

   * *Qué se ve:* Ilustración editorial del cordero maestro cerrajero simpático con chaleco verde pino, cinturón con herramientas y una gran llave maestra dorada en la mano.

2. **`urgencia-cordero-puerta.webp`** (Franja de urgencia de la Home `/` y `404.html`):

   * *Qué se ve:* El cordero cerrajero junto a una puerta de madera entreabierta mostrando un juego de ganzúas con gesto tranquilo y resolutivo.

3. **`quienes-somos-taller.webp`** (Cabecera de `/quienes-somos/`):

   * *Qué se ve:* El cordero cerrajero en su banco de trabajo artesanal rodeado de llaves, limas, bombines y planos técnicos.

4. **`contacto-cordero-maletin.webp`** (Cabecera de `/contacto/`):

   * *Qué se ve:* El cordero cerrajero caminando con su maletín de herramientas y un reloj marcando disponibilidad 24 horas.

5. **`servicio-apertura.webp`** (Tarjeta 1 Home + cabecera `/apertura-de-puertas/`):

   * *Qué se ve:* Ilustración limpia de una cerradura en corte transversal con ganzúas actuando sobre los pitones sin dañar el cilindro.

6. **`servicio-cambio.webp`** (Tarjeta 2 Home + cabecera `/cambio-de-cerradura/`):

   * *Qué se ve:* Ilustración de un bombín europeo de alta seguridad en latón dorado con escudo acorazado y llaves de seguridad.

7. **`servicio-cerrojo.webp`** (Tarjeta 3 Home + cabecera `/instalacion-de-cerrojo/`):

   * *Qué se ve:* Ilustración de un cerrojo suplementario de seguridad con barra de acero deslizante y cadena/pomo interior.

8. **`servicio-cierres.webp`** (Tarjeta 4 Home + cabecera `/cierres-metalicos/`):

   * *Qué se ve:* Ilustración de una persiana metálica enrollable de comercio con candado blindado de anclaje al suelo.

9. **`mapa-zonas-majadahonda.webp`** (Cabecera/acompañamiento del bloque de cobertura por zonas en la Home `/`):

   * *Qué se ve:* Viñeta panorámica ilustrada que reúne el carácter de Majadahonda: soportales de la Plaza Mayor, pinos del Monte del Pilar, chalés residenciales y comercios de Gran Vía.