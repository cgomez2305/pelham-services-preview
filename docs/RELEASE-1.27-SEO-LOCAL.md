# SEO local y calculadora de volumen: tema 1.27.0 / contenido 1.22.1

Tema **1.27.0** · Pelham Content **1.22.1** (sobre 1.21.14) · Pelham Applications **1.7.5** (sin cambios)

Aplica la parte del [plan de SEO local](SEO-LOCAL-AUDIT-PLAN-2026-11.md) que no depende del cliente. **No cambia ninguna URL activa, title ni H1** de las páginas del sitio nuevo.

## Cambios

### 1. Redirección de la ficha de Gardena y sitemap (contenido, `inc/local-seo-1.22.php`)

La 1.21.14 (otra sesión, 19/11/2026) ya redirige `/blog/`, `/team/`, `/forms/`, `/contact-us/` y los tres artículos antiguos, y envía las categorías a `/news/`. Esta versión solo añade lo que faltaba:

- **`/contact-information/` → `/locations/gardena-ca/` (301).** Es la web que enlaza el Perfil de Empresa de Google de Gardena. Search Console la marca como 404 desde el 13/11/2026. Conserva los parámetros `utm_*` y funciona en cualquier dominio.
- **`/blog/` fuera del sitemap.** Es la página de entradas: `url_to_postid()` no la resuelve, así que seguía en `wp-sitemap-posts-page-1.xml` aunque redirige. Ahora se excluye cualquier página de `pelham_legacy_paths()`.

### 2. Sección de tránsito en las páginas de ubicación (contenido)

Las tres sedes, en inglés y en español, tienen ahora una sección después de los datos de la sede:
- **Gardena:** «Shipping from Los Angeles to Florida», con los tres niveles.
- **Miami:** «Freight from Los Angeles to Miami», con Expedited, Regular y Economy.
- **Orlando:** «Freight from Los Angeles to Orlando», solo con Regular y Economy, porque Expedited cubre únicamente Homestead–West Palm Beach.

Cada nivel enlaza a la cotización con el nivel preseleccionado. Además hay enlaces a LTL, FTL y Cross-docking. Los plazos salen de `pelham_ltl_levels()` (los publicados), con la nota «estimados, no garantizados». No se publica ningún dato nuevo de la sede (horario, servicios en la instalación): eso queda pendiente del cliente.

Traducciones nuevas en `tools/i18n/ui-es.json`, compiladas con `build_dict.py`. De paso se añaden «Request Expedited/Regular/Economy», que salían en inglés en la página de LTL en español.

### 3. Schema (tema, `inc/seo.php`)

- **Organization:**
  - `name` «Pelham Services» (antes «Pelham»), con `legalName` «Pelham Services CA Corp» y `alternateName` «Pelham»;
  - logo actual del tema;
  - `telephone` y `contactPoint` (ventas, inglés/español).
- **WebSite:** `name` «Pelham Services». Es el nombre de sitio que Google puede mostrar.
- **LocalBusiness** de cada sede:
  - teléfono en formato E.164, `hasMap`, `image`, `areaServed` y `knowsAbout`;
  - Gardena enlaza su ficha de Google verificada en `hasMap` y `sameAs`. Miami y Orlando usan un enlace de Google Maps por dirección hasta que el cliente confirme su NAP. Se añaden en `pelham_terminal_profiles()`.
  - La página en español describe **la misma entidad** (mismo `@id` que la inglesa) en lugar de crear una segunda.
- No se usa `MovingCompany`: en schema.org es mudanzas de hogar, otro negocio.

### 4. H1 doble en `/es/contacto/` (tema, `functions.php`)

La página española se pintaba con la plantilla genérica, que añade un H1 encima del propio de la página. Ahora usa `page-contact.php`, igual que `/contact/`: un solo H1.

## Calculadora de pies cúbicos en la cotización LTL (contenido 1.22.1)

Muchos expedidores no saben cuántos pies cúbicos ocupa su carga, y la cotización LTL los pide. Dentro de «Shipment details» (solo con LTL) hay ahora un desplegable: **«Don't know the cubic feet? Calculate them from your pallet size.»**

- **Entrada:** número de pallets, largo, ancho y alto en pulgadas. Viene con 48 × 40, el pallet estándar.
- **Resultado:** pies cúbicos = pallets × largo × ancho × alto ÷ 1.728, con un decimal. Si ya hay peso, muestra también la densidad en libras por pie cúbico, solo como información: **no estima clase de flete ni precio**.
- **«Use this volume»:** rellena «Cubic feet» y, si está vacío, «Pieces» con el número de pallets.
- Las casillas de la calculadora no tienen `name`: no se envían ni son obligatorias, y no bloquean el formulario.
- Script en línea (`inc/quote-volume-1.22.php`), sin archivos `.js`. Estilos en `assets/offer.css` (versión `1.22.1`). Traducido al español.

**Pruebas (Playground, EN y ES, eligiendo el servicio con las tarjetas como un usuario):**
- 4 pallets de 48 × 40 × 50 pulg. y 1.800 lb dan «222.2 cubic feet · Density: 8.1 lb per cubic foot» (en español, «222.2 pies cúbicos · Densidad: 8.1 lb por pie cúbico»). El botón rellena 222.2 y 4 piezas.
- Oculta con «Help me choose» y con FTL; visible con LTL.
- El formulario completo se envía al servidor.
- Sin desbordes a 390 px. Sin errores de JavaScript.

## Pruebas de SEO local (WordPress Playground local, EN y ES, sobre 1.21.14)

- **Redirección:** `/contact-information/?utm_source=google&utm_medium=organic&x=1` devuelve 301 a `/locations/gardena-ca/?utm_source=google&utm_medium=organic`. También funciona en mayúsculas.
- **Sitemap** (forzado en local): sin `/blog/`, `/team/`, `/forms/` ni `/contact-us/`; sin taxonomías.
- **H1:** uno solo en `/contact/`, `/es/contacto/`, las seis páginas de sede, la home y About.
- **JSON-LD:** válido en 14 rutas. El `@id` de la sede es el mismo en EN y ES, y Orlando no muestra Expedited.
- **Visual:** sin desbordes a 1366 y 390 px. Sin errores de JavaScript.
- **PHP:** `php -l` sin errores. El zip del plugin sigue sin archivos `.js`.

## Instalación

1. **Copia de seguridad** reciente (cPanel o plugin).
2. *Plugins → Subir*: `dist/pelham-content-1.22.1.zip` (reemplazar). *Apariencia → Temas → Subir*: `dist/pelham-modern-1.27.0.zip` (reemplazar).
3. Vaciar la caché de Sucuri.
4. Comprobar:
   - `https://pelhamservices.com/contact-information/` → 301 a Gardena;
   - `/wp-sitemap.xml` sin taxonomías;
   - una sede, con la Prueba de resultados enriquecidos de Google.
5. Después, en el Perfil de Empresa de Gardena, cambiar el sitio web a `https://pelhamservices.com/locations/gardena-ca/?utm_source=google&utm_medium=organic&utm_campaign=gbp-gardena`.

## Medición de velocidad (Lighthouse de Data for SEO, escritorio, 11/11/2026)

| URL | Rendimiento | LCP | CLS | Respuesta del servidor |
|---|---:|---:|---:|---:|
| `/` | 93 | 1,05 s | 0 | 1,45 s |
| `/locations/gardena-ca/` | 95 | 0,93 s | 0,001 | 1,38 s |

Accesibilidad y SEO: 100. El punto débil es el tiempo de respuesta del servidor (~1,4 s; Sucuri devolvía `X-Sucuri-Cache: MISS`). Conviene revisar que Sucuri cachee el HTML de las páginas públicas. Pendiente: medición móvil y datos de campo (CrUX/Search Console).
