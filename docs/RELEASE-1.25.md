# Revisiones del cliente del 28 de octubre: tema 1.25 / contenido 1.21

Tema **1.26.3** · Pelham Content **1.21.7** · Pelham Applications **1.4.1** (sin cambios)

Cambios del documento `WEB_CONTENT_REVISIONS_10-28`. Se mantienen las URL, los títulos SEO, los H1 y los H2 con keywords.

## Cambios

| Punto del documento | Qué cambia |
|---|---|
| **Home** · añadir botón Home | **Home** es el primer elemento del menú principal (**Inicio** en español). Solo se marca como página actual en la portada, no en las demás páginas. |
| **Who we ship for** | Nueva entrada: «Connecting California production directly to Florida supply chains, from single pallets to high-volume distribution.». También cambian las cuatro descripciones (Suppliers, Distributors, Manufacturers, Freight forwarders). Se mantienen el título y el enlace «How we work with your business». Todo está traducido al español. |
| **Request a quote** · eliminar llamadas | Se quita la barra «Call Pelham Services Gardena / Los Angeles · Miami · Orlando». El texto pide ahora los **códigos ZIP** de recogida y entrega, no «city/state/ZIP». |
| **Quoting LTL / FTL** | El origen y el destino son **códigos ZIP de 5 dígitos**. Según el servicio elegido aparece **Shipment details**: <br>**LTL:** Pieces, Weight, **Cubic feet**, Commodity y Value. <br>**FTL:** Pieces, **Total weight**, Commodity y Value. <br>Con LTL o FTL el mensaje pasa a ser opcional («Anything else we should know?»). «Help me choose» y Cross-docking siguen pidiendo el mensaje y no muestran estos campos. |
| **Our network** · eliminar Los Angeles | La instalación se llama **«Pelham Services Gardena»** en el título, el H1, las tarjetas de la red, Contacto, el pie de página y los textos de LTL, About y Our network, en inglés y en español. |
| **About** · LTL lleva a Services con otras imágenes | Ver la explicación abajo. Se corrige solo. |

### Lo que no cambia, por SEO

- La URL de Gardena: `/locations/gardena-ca/` y `/es/ubicaciones/gardena-los-angeles/`.
- El título de búsqueda «Pelham Services Gardena | Los Angeles Freight Facility». La gente busca «Los Angeles», así que se queda en el título de Google, pero no en la página.
- Las keywords del corredor («Los Angeles to Florida», «LTL from Los Angeles to Miami»…). Es la ruta del servicio, no el nombre de la instalación.

## Copia de los documentos firmados por correo (Applications 1.7.5)

**Nuevo ajuste** en *Pelham Applications → Settings · email and retention*: «Send a copy of the signed documents (PDF) to». En producción se configura con `gabrielreveron@pelhamservices.com`. Si se deja vacío, no se envía.

**Qué envía:** con cada solicitud o reclamación enviada (no las de prueba), un correo aparte «Pelham — signed documents PEL-… · Empresa» con:
- un PDF por documento firmado, con el diseño de Pelham: Customer application, Credit application (si pidió crédito) y Transport terms; o Freight claim en las reclamaciones;
- los archivos del cliente que hayan pasado el análisis de seguridad. Sin escáner configurado no se adjuntan; siguen en WordPress.

**Cómo funciona:**
- Los PDF se generan al enviar el correo y no se guardan en la cola.
- Si la generación falla, el correo se reintenta como los demás.
- Los PDF incluyen datos bancarios y fiscales completos; el correo lo advierte.

**Probado:**
- Solicitud con crédito: 3 PDF de 60–70 KB.
- Reclamación: 1 PDF.
- Correo real extraído y PDF revisados: datos, firma y registro de firma electrónica.

## Correos del registro al instante (Applications 1.7.4)

**Antes:** los correos del registro y de las reclamaciones (enlace privado, aviso a ventas, acuse de recibo, corrección y cambio de estado) quedaban en cola y los enviaba la tarea programada. En el servidor corre cada 5 minutos, así que el enlace podía tardar hasta 5 minutos.

**Ahora:**
- Se envían en la misma petición: la prueba local tardó medio segundo.
- La cola queda como reintento. Si el envío falla, se repite con espera creciente (1, 2, 4… minutos, hasta 5 intentos).
- Si el envío sale bien, se borra el reintento pendiente.

**Probado:** envío inmediato, fallo simulado con reintento y recorrido completo (solicitud en inglés y reclamación en español).

## Limpieza de URLs antiguas en Google (contenido 1.21.14)

La cobertura de Search Console del 19/11 mostraba indexadas páginas y entradas de la web anterior que duplican las nuevas, archivos de categorías y etiquetas sin contenido propio, y URLs numéricas antiguas.

| URL indexada | Qué era | Ahora |
|---|---|---|
| `/news/hello-world/` | Entrada original «How Pelham Services Elevates Logistics…» | 301 → `/news/how-pelham-elevates-logistics-in-ca-fl/` |
| `/news/technology-transforms-last-mile-delivery-across-the-nation/` | Entrada original «Navigating Challenges…» | 301 → `/news/navigating-challenges-in-us-logistics/` |
| `/news/rising-demand-for-sustainable-freight-solutions-in-the-u-s/` | Entrada original «The Future of Logistics…» | 301 → `/news/future-of-logistics-trends-pelham-is-embracing/` |
| `/blog/` | Página «News» antigua, mostraba artículos en español | 301 → `/news/` |
| `/contact-us/` | Página «Contact Us» antigua | 301 → `/contact/` |
| `/team/` | Página «Team» antigua; el equipo está en About | 301 → `/about/` |
| `/forms/` | Página «Register» antigua | 301 → `/register/` |
| `/news/category/…`, `/news/tag/…` | Archivos sin contenido propio | 301 → `/news/` y noindex |
| `?page_id=`, `?p=`, `?cat=` | URLs numéricas de la web anterior | 301 directo a la página nueva, sin pasar por la antigua |

- **Redirecciones activas por defecto:** las redirecciones antiguas de `?page_id=` estaban desactivadas en producción (opción `pelham_legacy_redirects` sin definir). Ahora vienen activadas; se pueden apagar en *Pelham Company → SEO & migration*.
- **Sitemap:** ya no incluye las categorías, las etiquetas ni las páginas y entradas que redirigen.
- **Contenido:** no se borra ninguna página ni entrada, solo se redirigen.

## Enlace privado pegado en la misma pestaña (Applications 1.7.3)

Si el cliente ya tenía abierta la página de registro o de reclamaciones y pegaba en esa misma pestaña el enlace del correo, no pasaba nada: solo cambia la parte después de «#» y el navegador no recarga la página. Ahora la página detecta el enlace y se recarga sola. Al pulsar el enlace desde el correo, que abre una pestaña nueva, ya funcionaba.

**Prueba completa en WordPress 6.8.3, en el navegador, sin modo de prueba**, con la solicitud de cuenta en inglés y la reclamación en español:

1. «Start with your email» → mensaje «Check your email…» y correo con el enlace privado.
2. El enlace abre el formulario. Usado por segunda vez, se rechaza (un solo uso).
3. Se guarda el borrador. Al volver con el mismo navegador sigue abierto.
4. Desde otro dispositivo, pidiendo un enlace nuevo, aparecen los datos guardados.
5. Factura adjunta (en la reclamación), firmas y envío → estado «received».
6. Llegan el aviso a ventas y el acuse al cliente, y se muestra la pantalla final en el idioma de la página.

## Correos más limpios y adaptados al móvil (contenido 1.21.13 / Applications 1.7.2)

- **Botón:** el relleno va en la celda, no en el enlace. Ya no se deforma en Outlook, en Gmail ni con la traducción automática, y sin flecha.
- **Pie:** la dirección y el teléfono son enlaces discretos (Google Maps y llamada), así Gmail no los convierte en enlaces azules subrayados.
- **Móvil:** en pantallas estrechas las filas se apilan (etiqueta encima, dato debajo), el botón ocupa todo el ancho y la tarjeta usa la pantalla completa.
- **Nivel LTL:** en filas separadas (Service level, Transit time y Coverage) en lugar de un texto con barras.
- **Unidades:** con su unidad y separador de miles (1,800 lb y 220 cu ft).
- **Textos más naturales:**
  - arriba solo la fecha;
  - títulos como «Quote request from Maria Lopez» o «New account application from Acme»;
  - secciones en minúsculas (Contact, Shipment, Freight);
  - botón «Reply to Maria».

## Correos con el diseño de la web (contenido 1.21.12 / Applications 1.7.1)

Todos los correos de la web usan ahora la misma plantilla HTML: logo, línea verde, título, datos ordenados en tablas y botón de acción. Lleva además una versión de texto plano para los programas de correo que no muestran HTML. Está hecha con tablas y estilos en línea, así que se ve igual en Outlook, Gmail y el móvil.

| Correo | Para quién | Contenido |
|---|---|---|
| Cotización | Equipo | Cliente, envío (servicio, nivel LTL, ZIP), mercancía, mensaje y botón «Reply to …». Si llega desde la web en español, lo avisa en un recuadro. |
| Contacto | Equipo | Datos del cliente, mensaje y botón para responder. |
| Enlace privado del registro o la reclamación | Cliente | Botón «Continue securely» / «Continuar de forma segura», en el idioma de la página. |
| Nueva solicitud o reclamación | Equipo (ventas) | Referencia, empresa, contacto, correo, teléfono, crédito solicitado o datos de la reclamación, y botón «Review the request» al administrador. |
| Acuse de recibo | Cliente | Referencia y fecha (día/mes/año en español). |
| Información solicitada y cambio de estado | Cliente | La corrección pedida o el nuevo estado, con su referencia. |

Los asuntos son más claros, por ejemplo `Quote request · Less Than Truckload (LTL) · 90248 → 33166 · Maria Lopez`.

## Errores visibles en Cotizar y Contacto (contenido 1.21.11)

En el sitio en vivo, una cotización con un código postal de 6 dígitos (760044) «no se enviaba ni decía qué faltaba». El navegador bloqueaba el envío, pero su aviso es una burbuja que desaparece al instante y dice «Please match the requested format».

Ahora, al pulsar enviar con datos incorrectos:
- cada campo con error muestra un mensaje fijo debajo, en rojo («Enter a 5-digit US ZIP code, for example 90248.», «This field is required.», etc.);
- aparece un aviso junto al botón («Please correct the highlighted fields before sending.»);
- la página salta al primer campo que hay que corregir;
- al corregir un campo, su mensaje desaparece.

Todo está traducido al español, y los ZIP llevan además el texto de ayuda en el propio campo.

## Sin archivo .js en el plugin de contenido (contenido 1.21.7)

Con la versión 1.21.6, Defender siguió marcando `assets/offer.js`, aunque ya estaba en formato legible. Como la detección es heurística y no se sabe qué rasgo la provoca, se quitó el archivo:
- **El script va en línea.** El comportamiento del formulario se imprime dentro de la página (`wp_add_inline_script`), desde `inc/quote-form-script.php`. El ZIP del plugin de contenido ya no contiene ningún archivo `.js`.
- **El enlace preselecciona el nivel en el servidor.** Un enlace como `/quote/?service=freight-consolidation&ltl_level=regular` deja el nivel elegido desde PHP; el script ya no lee la dirección de la página.
- **Pruebas:**
  - las cotizaciones LTL, FTL, «Other» y la nota de perfumes funcionan igual;
  - el nivel llega preseleccionado desde el enlace, en EN y ES, con su nota de cobertura;
  - las 60 páginas, sin errores.

Esto también evita que Windows marque el archivo en la caché del navegador de los visitantes.

## Falso positivo de Windows Defender (tema 1.26.3 / contenido 1.21.6 / Applications 1.4.4)

Al descargar `pelham-content-1.21.5.zip`, Windows Defender marcó `assets/offer.js` como «Trojan:Script/Ulthar.A!ml» y lo puso en cuarentena. Por eso el ZIP llegaba roto y WordPress respondía «Incompatible Archive».

- **Es un falso positivo.** El sufijo `!ml` indica una detección heurística (machine learning), no una firma de malware. `offer.js` son 3 KB de código propio que solo muestra u oculta campos del formulario de cotización: no hace peticiones de red, no usa `eval` y no descarga ni ejecuta código.
- **Causa probable:** el código estaba compactado en una sola línea, un patrón que la heurística asocia a scripts ofuscados.
- **Corrección:**
  - `offer.js` se reescribió en formato legible y comentado, con el mismo comportamiento;
  - `applications.js`, `admin.js`, `editorial.js` y `motion.js` se reformatearon automáticamente (jsbeautifier) por la misma razón;
  - la librería de terceros `motion-mini-14.1.0.min.js` no se modificó.
- **Caché:** la dirección de `offer.js` llevaba `?ver=1.21.0` desde hace varias versiones, así que una caché podía servir el script antiguo. Ahora lleva `?ver=1.21.6`.
- **Pruebas:**
  - cotizaciones LTL, FTL, «Other», nota de perfumes y errores en EN/ES;
  - solicitud con 4 firmas, reclamación y botones de prueba;
  - panel de administración;
  - las 60 páginas sin errores de JavaScript.

Si Defender vuelve a marcar un archivo: en *Seguridad de Windows → Protección contra virus y amenazas → Historial de protección*, abrir la alerta, elegir *Permitir en el dispositivo* y descargarlo de nuevo. También se puede informar del falso positivo a Microsoft en https://www.microsoft.com/wdsi/filesubmission.

## Iconos en iPhone (tema 1.26.2 / contenido 1.21.5)

El cliente vio en iPhone un cuadro azul con una flecha, junto a «Request Expedited/Regular/Economy». Era el carácter de texto «↗», que iOS muestra como emoji. Se cambió por la flecha dibujada en CSS que usa el resto de la web (`.direction-arrow`):
- en las tarjetas de niveles LTL (portada y página de LTL);
- en el enlace «Back to home» de la página 404.

Revisé las 60 páginas: no queda ningún carácter que iOS convierta en emoji.

## Logo del pie de página (tema 1.26.1)

El pie de página usa el mismo logo que la cabecera en su versión para fondos oscuros: pájaro verde y texto blanco. Los archivos nuevos se llaman igual que los antiguos, así que el navegador o la caché de Hostinger podían seguir mostrando el logo horizontal anterior. Desde la 1.26.1, la dirección de los dos logos lleva una huella del archivo (`?ver=…`). Cuando se cambia el logo, cambia la dirección y todas las cachés cargan el nuevo.

## Commodity por categorías (contenido 1.21.4)

El cliente explicó que «commodity» es el **tipo de mercancía**, que va clasificado, y que con él el equipo ya sabe cómo es la carga y cómo viene empacada. En LTL y FTL el campo es ahora:

- **Commodity (type of goods)**: una lista obligatoria con 12 categorías.
  - Apparel and textiles · Footwear · Auto parts and accessories · Perfume and cosmetics · Costume jewelry and accessories · Electronics and appliances · Furniture and home goods · Food and beverages (non-perishable) · Packaging, paper and supplies · Building materials and hardware · Machinery and equipment · Other.
  - En español: Ropa y textiles, Calzado, Autopartes, Perfumes y cosméticos, Bisutería, etc.
- **Describe the goods**: opcional, con el ejemplo «sneakers in cartons, 12 pairs per box». Si eligen **Other**, pasa a ser obligatorio.
- Una nota explica para qué sirve: «The commodity is the type of goods you are shipping. It tells our team how the freight looks and how it is packed…».
- Con **Perfume and cosmetics** aparece un aviso: los productos con alcohol pueden estar regulados como materiales peligrosos y el equipo confirmará la documentación y el empaque.
- El correo al equipo incluye `Commodity: Footwear` y `Commodity details: …`.
- El servidor solo acepta categorías de la lista y exige la descripción con «Other».

La lista de categorías está en `pelham_commodities()`, en `pelham-content.php`. Si el cliente usa otra clasificación, se cambia ahí y en `tools/i18n/ui-es.json`.

De paso se corrigió «(optional)», que salía en inglés en algunos campos del español; ahora es «(opcional)».

## Logo real (1.26.0 / 1.21.3)

- El logo nuevo es el real del cliente (pájaro sobre «Pelham Services»), con los colores de la web y sin fondo:
  - pájaro en el verde de la web, `#00a858` (el del botón principal);
  - texto en el tono oscuro del sitio, `#101713`;
  - versión para fondo oscuro, con el texto en blanco, para el pie de página.
- Se quitó el fondo calculando la transparencia de cada píxel, así los bordes quedan suaves y sin halo blanco.
- Web:
  - cabecera a 52 px de alto (46 px en móvil) para que «SERVICES» se lea;
  - pie de página a 150 px de ancho.
- Archivos en alta resolución (928 × 554, PNG transparente): `brand/pelham-logo-color-928.png` y `brand/pelham-logo-white-928.png`.
- Si en *Apariencia → Personalizar → Identidad del sitio* hay un logo subido, WordPress muestra ese en lugar del del tema. Hay que quitarlo o subir `brand/pelham-logo-color-928.png`.

## Segunda ronda del cliente (1.25.2 / 1.21.2)

- **Commodity:** el ejemplo del campo es ahora «e.g. wearing apparel, auto parts» («p. ej., ropa, autopartes» en español). Commodity es el tipo de mercancía.
- **«Dos páginas bajo Services».** No hay dos páginas grabadas: `/services/` es la página general y `/services/freight-consolidation/` es la página de LTL, con su propia foto. Lo comprobé en el sitio de Hostinger: desde About, la tarjeta LTL abre la página de LTL, igual que desde Services. La confusión venía del menú, que resaltaba «Services» igual en las dos páginas. Ahora:
  - en la página general, «Services» sigue resaltado con el fondo verde;
  - en una página de servicio (y de ubicación o artículo), el menú solo subraya la sección, así se ve que es una subpágina;
  - el breadcrumb sigue mostrando Home › Services › LTL.
- **Menú móvil.** Los enlaces a servicios tenían los nombres antiguos (Dedicated transport, Freight consolidation, Transloading). Ahora son Less Than Truckload (LTL), Full Truckload (FTL) y Cross-Docking & Palletizing, en el mismo orden que en Services, y se marca el servicio en el que estás.

## Revisión visual (1.25.1 / 1.21.1)

Revisé las 60 páginas (EN/ES) a 1366, 1024 y 390 px, con capturas de los casos dudosos.

| Dónde | Problema | Corrección |
|---|---|---|
| Portada · Who we ship for | Con la entrada más larga, el título se partía en 4 líneas («Who / we / ship / for.»). | El título conserva sus 2 líneas y el texto se ajusta a su columna. |
| Cotizar · «Getting ready to ship?» y «Request rates…» | Las dos tarjetas estaban pegadas, sin separación. | 20 px entre tarjetas. |
| Services, About, Portada · tarjeta LTL | La etiqueta «1 to 7 pallets» ocupaba una columna: el título caía en 3 líneas y la descripción no se alineaba con FTL y Cross-docking. | La etiqueta va debajo del título y las tres tarjetas comparten columnas. |
| Our network · tarjetas | En móvil había un hueco vacío arriba y el título quedaba pegado a la dirección; había una línea vacía de horario. | El título va arriba, separado de la dirección, y sin líneas vacías. |
| Services · entrada → tarjetas | Poco espacio entre el párrafo y la primera tarjeta. | 32 px. |
| Portada · red | Todavía decía «Los Angeles, Orlando and Miami facilities». | «Gardena, Orlando and Miami», en EN y ES. También en la actualización del administrador. |

Si un sitio ya aplicó la 1.21.0, el aviso aparece de nuevo una sola vez para cambiar la frase de la portada.

## El problema de About → LTL

En el sitio del cliente, WordPress usaba los **enlaces permanentes «simples»** (`?page_id=…`). Con esa configuración, las direcciones de los servicios, como `/services/freight-consolidation/`, no existen y WordPress muestra la portada en su lugar. Por eso aparecían otras imágenes según desde dónde se entraba.

Desde 1.20.5 el plugin cambia la estructura a `/news/%postname%/`, pero en ese caso no volvía a registrar las direcciones de servicios y ubicaciones. En 1.21.0 sí lo hace. Al entrar en el administrador después de actualizar, `/services/…`, `/locations/…` y `/es/servicios/…` funcionan sin tocar *Ajustes → Enlaces permanentes*.

## Correo de cotización

El correo al equipo incluye ahora líneas claras: Origin ZIP, Destination ZIP, LTL level (solo LTL), Pieces, Weight (lb) o Total weight (lb), Cubic feet (solo LTL), Commodity y Value (USD). Se mantiene «Language: Spanish (reply in Spanish)» para las cotizaciones en español.

El servidor valida los mismos datos que el navegador, con errores junto a cada campo en el idioma de la página:
- ZIP de 5 dígitos (o ZIP+4);
- piezas: número entero de 1 o más;
- peso y pies cúbicos mayores que 0;
- valor de 0 o más;
- mercancía obligatoria.

## Instalación en un sitio existente

1. Subir el tema `pelham-modern-1.26.3.zip` y el plugin `pelham-content-1.21.7.zip`; reemplazan a los anteriores.
2. Entrar en el administrador. Aparece el aviso **«the client’s web revisions of October 28 are ready»**; pulsar **Apply web revisions (save backups)**. El botón hace esto:
   - cambia solo las frases afectadas de Quote, About, Our network, Gardena y LTL, en inglés y en español;
   - quita la barra de llamadas;
   - renombra Gardena (título y descripción de búsqueda);
   - añade **Home** al principio del menú.
3. Las páginas anteriores se guardan en cada página (`pelham_before_revisions_1_21`) y en sus revisiones.

Si alguien ya editó a mano alguna de esas frases, el botón no la toca: solo sustituye el texto original exacto.

## Pruebas (WordPress local, inglés y español)

- **Actualización en un sitio existente:** 10 páginas actualizadas (5 en inglés y 5 en español), Home añadido al menú y el aviso desaparece.
- **Cotización LTL:** Regular, 4 piezas, 1800 lb, 220 ft³. Se envía y el correo trae cada campo.
- **Cotización FTL:** 26 piezas, 42 000 lb de «Total weight», sin mensaje. Se envía; no se piden pies cúbicos.
- **«Help me choose» y Cross-docking:** sin campos de detalle; el mensaje es obligatorio; se envían.
- **Datos no válidos** (ZIP «Gardena» o «902», campos vacíos): seis errores junto a cada campo, en inglés y en español.
- **Menú** a 1024, 1100, 1180, 1280 y 1440 px: una sola línea, sin desbordes, en los dos idiomas.
- **Auditorías:**
  - WordPress: 60 URL sin errores PHP ni JS.
  - Enlaces: 60 páginas de WordPress y 58 de la vista previa, sin enlaces rotos.
  - Vista previa estática: solo las 4 incidencias conocidas de `/claims/`, que no existe en la vista estática.
