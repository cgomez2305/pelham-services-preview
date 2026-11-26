# Auditoría on-page: títulos, imágenes y estructura — 26 de noviembre de 2026

Producción revisada: tema 1.27.0 · contenido 1.22.1 (las 56 URL del sitemap). Correcciones en **tema 1.27.1 · contenido 1.22.2**.

## Hallazgos y correcciones

| # | Hallazgo | Gravedad | Corrección |
|---|---|---|---|
| 1 | **`/services/` mostraba la página de la web antigua**: «Explore Our Services», tarjetas Local/Interstate/Final Mile, «flota de más de 30 camiones», GPS, instalaciones en Jacksonville y Tampa, un slider de 1920 × 600 sin medidas y H4 sin H3. La migración 1.8 nunca incluyó esta página. Es la página central de servicios y contradecía la oferta. | Crítica | Contenido 1.22.2 (`inc/services-page-1.22.php`): en la primera visita al administrador, si la página conserva ese contenido antiguo, se sustituye por la versión vigente de `data/pages.json` (introducción LTL, tarjetas de servicio y niveles). Copia en revisiones y en `pelham_before_1_22`. H1 «Freight transportation services», H2 → H3 sin saltos. |
| 2 | **Logo antiguo en la cabecera de las 56 páginas** (`cropped-pelham-black-1.png`, 156 × 96, subido en *Personalizar → Identidad del sitio*), con `alt` vacío. El logo real solo aparecía en el pie. | Alta (marca) | Tema 1.27.1: la cabecera usa siempre el logo real del tema (`assets/pelham-logo.png`) con `alt="Pelham Services"`. |
| 3 | **Marca inconsistente en los títulos**: 33 de 56 terminaban en «\| Pelham», otros en «\| Pelham Services» y 5 sin marca. Los títulos de WordPress usaban «– Pelham». | Media | Tema 1.27.1: sufijo único **«\| Pelham Services»** (`pelham_brand_title()`). La parte de keyword no cambia. Si el título completo pasaría de 66 caracteres, se queda sin sufijo. Solo 6 títulos demasiado largos tienen una base más corta que conserva la keyword (tabla abajo). |
| 4 | `og:site_name`, `og:image:alt` por defecto, «Published by», el © del pie y textos de respaldo decían «Pelham» (el nombre del sitio en WordPress). | Media | «Pelham Services» en el front-end; el pie dice «© 2026 Pelham Services CA Corp». El nombre del sitio en *Ajustes → Generales* no se toca. |
| 5 | La imagen para compartir (`og:image`, WebP de 1600 px) no tenía medidas. | Baja | Se añaden `og:image:width` (1600), `og:image:height` (1067) y `og:image:type`. |
| 6 | `<html lang="en">` en inglés frente a `es-US` en español y `en-US` en hreflang. | Baja | `lang="en-US"` en las páginas inglesas. |

### Títulos que cambian de base (resto: solo el sufijo)

| URL | Antes | Ahora |
|---|---|---|
| /news/navigating-challenges-in-us-logistics/ | Planning for freight delays and changes on a California–Florida shipment \| Pelham (81) | Freight Delays on California–Florida Shipments \| Pelham Services (65) |
| /news/transloading-vs-cross-docking/ | Cross-docking, transloading and palletizing: which do you need? \| Pelham (72) | Cross-Docking vs. Transloading vs. Palletizing \| Pelham Services (64) |
| /news/container-transloading-documents-preparation/ | Preparing a container-to-truck transfer with Pelham \| Pelham (60, marca repetida) | Container Transloading Requirements \| Pelham Services (53; coincide con el H1) |
| /es/blog/diferencia-entre-ltl-y-ftl/ | Diferencia entre LTL y FTL: qué significa cada una \| Pelham | Diferencia entre LTL y FTL: significado \| Pelham Services |
| /es/blog/cross-docking-transbordo-y-paletizado/ | Qué es el cross-docking, el transbordo y el paletizado | Cross-docking, transbordo y paletizado \| Pelham Services |
| /es/blog/preguntas-sobre-tecnologia-en-el-transporte-de-carga/ | Tecnología en el transporte de carga: preguntas clave | Tecnología en el transporte de carga \| Pelham Services |

No cambian: home, sedes, About y Contacto (ya empiezan por o contienen «Pelham Services»), y «¿Cuánto cuesta enviar un pallet de California a Florida?», cuya pregunta es la keyword y con marca superaría el límite. Las URL y los H1 no cambian.

## Lo que ya estaba bien

- **Meta descriptions:** únicas, de 110 a 157 caracteres (72–102 en páginas legales, aceptable).
- **H1:** uno por página en las 56 URL, salvo `/es/contacto/` (corregido en 1.27.0).
- **Jerarquía:** sin saltos, salvo `/services/` (corregida).
- **Landmarks:** `header`, `nav`, `main` y `footer` en todas las páginas, con un solo `main`.
- **Fotos:** 21 fotos propias en WebP con `srcset` (640/960/1600), `width`/`height`, `alt` descriptivo en inglés y español, `fetchpriority="high"` en la imagen principal y `loading="lazy"` en las demás.
- **Pie:** los H3 (Explore y nombres de las sedes) son normales en un pie y no se cambian.

## Por qué el proyecto parece estancado

1. **Antigüedad:** la web nueva se publicó en octubre de 2026. Google tarda de 3 a 6 meses en asentar una migración completa, sobre todo en un dominio con poca autoridad temática.
2. **Enlaces externos de baja calidad:** 333 dominios enlazan a pelhamservices.com, pero con una puntuación de spam de 41 sobre 100. Son sobre todo blogs, blogspot y comentarios, probablemente de un propietario anterior del dominio, que existe al menos desde 2019. Ningún enlace viene del sector logístico.
3. **Enlaces rotos:** 523 de esos enlaces apuntan a 125 páginas que ya no existen. Si alguno es de calidad, conviene redirigirlo (siguiente paso propuesto).
4. **Lo local pesa más que el orgánico:** en «pelham services» manda la ficha de Miami, con 3,0 estrellas. Las reseñas y fichas que el cliente está trabajando tendrán más efecto que cualquier cambio on-page.
5. **Contenido:** el blog cubre la decisión de compra del corredor, pero aún no tiene piezas con demanda propia (ver [estado y blog](SEO-ESTADO-Y-BLOG-2026-11-24.md)).

El on-page ya no es el cuello de botella después de esta versión. Los siguientes pasos con más impacto son medir con Search Console, sumar autoridad real (asociaciones, clientes y proveedores que enlacen) y mejorar la reputación local.

## Pruebas (WordPress Playground, EN y ES)

- **`/services/`** con el contenido antiguo simulado: tras entrar al administrador muestra la versión vigente (H1 → H2 → H3, sin imágenes sin medidas). Una segunda visita no repite la migración.
- **Títulos:** «Pelham Services \| California to Florida Trucking», «Freight Delays on California–Florida Shipments \| Pelham Services», «Freight Quote Requirements & Checklist \| Pelham Services», «Diferencia entre LTL y FTL: significado \| Pelham Services», 404 «Page not found \| Pelham Services».
- **Resto:** logo real en la cabecera, `lang` en-US/es-US, `og:site_name` «Pelham Services», `og:image:width` 1600 y © «Pelham Services CA Corp» en las 11 rutas probadas.
- **PHP:** `php -l` sin errores.

## Instalación

1. Hacer una copia de seguridad.
2. Subir y reemplazar `pelham-content-1.22.2.zip` y `pelham-modern-1.27.1.zip`.
3. **Entrar al administrador** una vez: se corrige `/services/` y aparece un aviso.
4. Vaciar la caché de Sucuri.
5. Opcional: en *Apariencia → Personalizar → Identidad del sitio*, quitar el logo antiguo (ya no se usa).

## Verificación en producción (tema 1.27.1 · contenido 1.22.2)

Rastreo de las 56 URL del sitemap, sin caché de Sucuri:

| Comprobación | Resultado |
|---|---|
| HTTP | 56/56 con 200; ninguna URL del sitemap redirige (`/blog/` ya no aparece) |
| Title | Todos con «Pelham Services», únicos y de 66 caracteres o menos (salvo la pregunta «¿Cuánto cuesta enviar un pallet de California a Florida?», sin sufijo a propósito) |
| Meta description | Única en cada página, de 70 a 160 caracteres |
| Canonical | Autorreferente en las 56 |
| hreflang | `en-US`/`es-US` recíproco y con autorreferencia en las 56 |
| H1 y jerarquía | Un H1 por página y sin saltos de nivel (incluidas `/services/` y `/es/contacto/`) |
| `lang` | `en-US` en inglés y `es-US` en español |
| Open Graph y Twitter | Completos; `og:site_name` «Pelham Services»; `og:image` 1600 × 1067 |
| JSON-LD | Válido en todas. Organization «Pelham Services» con logo real y teléfono; LocalBusiness por sede con `hasMap`; Service; Article |
| Imágenes | Todas con `alt` y medidas |
| Enlaces internos | 102 destinos (páginas, imágenes y recursos): 0 errores y 0 redirecciones |
| Contenido heredado | Ninguno. Las menciones de «GPS» son aclaraciones de que Pelham no ofrece GPS en vivo |
| Ficha de Gardena | `/contact-information/?utm_…` → 301 a `/locations/gardena-ca/?utm_…` |
| Visual | Logo real en la cabecera (escritorio y móvil); `/services/` con el contenido vigente |

Nota: justo después de subir los zips, 4 páginas seguían mostrando un HTML anterior desde la caché. Al pedirlas de nuevo ya estaban actualizadas.
