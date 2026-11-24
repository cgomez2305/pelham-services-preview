# Estado SEO y propuesta para el blog — 24 de noviembre de 2026

Fuentes:
- rastreo de las 57 URL del sitemap de producción (24/11/2026);
- Search Console (404 de `/contact-information/`, captura del usuario del 15/11);
- Data for SEO: keywords posicionadas, con datos de septiembre de 2026, y volúmenes de Google Ads EE. UU. del 24/11/2026;
- la documentación del repositorio.

## 1. Dónde estamos

### Técnico (producción: tema 1.26.3 · contenido 1.21.14 · Applications 1.7.5)

| Elemento | Estado |
|---|---|
| URL antiguas duplicadas (`/blog/`, `/team/`, `/forms/`, `/contact-us/`, `hello-world`…) | Redirigen con 301 desde la 1.21.14 ✔ |
| Categorías y etiquetas | Redirigen a `/news/` y salieron del sitemap ✔ |
| Sitemap | 57 URL, todas 200, con canonical propia y hreflang. **Sigue incluyendo `/blog/`**, que redirige: corregido en 1.22.x |
| `/contact-information/` | **404**. Es la web de la ficha de Google de Gardena: corregido en 1.22.x |
| `/es/contacto/` | **Dos H1**: corregido en tema 1.27.0 |
| Velocidad | Lighthouse en escritorio: 93–95, LCP de unos 1 s y CLS 0. Respuesta del servidor de ~1,4 s (revisar la caché de Sucuri) |

**Pendiente de subir:** `dist/pelham-content-1.22.1.zip` y `dist/pelham-modern-1.27.0.zip`, rehechos sobre la 1.21.14 ([notas](RELEASE-1.27-SEO-LOCAL.md)).

### Visibilidad orgánica

Data for SEO solo detecta a pelhamservices.com en búsquedas de **marca**:
- «pelham services»: posición 4 en orgánico y n.º 1 en el pack local;
- «pelham transportation»: posición 6.

No aparece en **ninguna búsqueda sin marca**. Es lo esperable: el sitio nuevo se publicó en octubre y la instantánea es de septiembre. Search Console dirá si ya entran impresiones sin marca. Para medirlo, conectar Search Console a OpenSEO o compartir una exportación de «Rendimiento → Consultas» de 3 meses.

**Alerta local:** en el pack local de «pelham services» aparece la **ficha de Miami**, con el teléfono 305-805-9082 (que no está en la web) y una nota que **ha bajado de 3,9 a 3,0** (41 reseñas). Es lo primero que ve quien busca la marca. Hay que responder las reseñas y aclarar el NAP de Miami con el cliente.

## 2. El blog hoy

- 11 artículos en inglés y 11 en español, todos con su par hreflang.
- **Cubre bien** la decisión de compra en el corredor:
  - LTL vs FTL;
  - coste de un pallet;
  - qué incluir en una cotización;
  - recargo de combustible;
  - envíos recurrentes;
  - cross-docking y transloading;
  - contenedores;
  - entrega a forwarders en Miami;
  - planificación y retrasos;
  - tecnología;
  - proceso de Pelham.
- **No cubre** las preguntas con más volumen del sector, que son las que traen enlaces y tráfico arriba del embudo: clase de flete, densidad y bill of lading. Tampoco las dos piezas del plan que siguen sin publicar: elegir Expedited/Regular/Economy y cómo paletizar.
- **Español:** el volumen en EE. UU. es muy bajo («carga consolidada» 30/mes, «que es ltl» 20, «envio de pallets» 10). Conviene mantener las traducciones de las piezas prioritarias, sin abrir temas solo en español.

## 3. Oportunidades medidas (Google Ads EE. UU., mensual)

| Keyword | Volumen | Encaje con Pelham | Formato |
|---|---:|---|---|
| freight class calculator | 14.800 | Alto: el formulario ya pide peso y pies cúbicos | **Herramienta** |
| freight class | 2.900 | Alto | Guía unida a la herramienta |
| freight density calculator | 1.600 | Alto | Misma herramienta |
| bill of lading / what is a bill of lading | 27.100 / 6.600 | Medio: muy competida, pero útil para clientes | Guía |
| ltl transit time / how long does ltl shipping take | 90 / 30 | Muy alto: Pelham publica plazos propios | Guía del plan (niveles LTL) |
| how to palletize a shipment | 50 | Alto: servicio de paletizado | Guía del plan (revisión de operaciones) |

Los volúmenes no son tráfico asegurado. Las calculadoras de clase compiten con webs de transportistas grandes, pero una herramienta propia, en inglés y español, enlazada desde la cotización es el único contenido de esta lista que puede atraer enlaces de forma natural.

## 4. Propuesta (orden de impacto/esfuerzo)

| # | Pieza | Por qué | Depende de |
|---|---|---|---|
| 1 | **Calculadora de densidad (y clase estimada)** en `/tools/freight-density-calculator/` y `/es/herramientas/calculadora-de-densidad/`. Entrada: medidas, número de pallets y peso. Salida: pies cúbicos, densidad (lb/ft³) y, si el cliente lo aprueba, clase estimada. Botón «Usar estos datos en la cotización». | Más volumen y encaje; resuelve las «unidades del peso volumétrico» pendientes; el script va en línea (sin archivo .js) | Confirmar si Pelham cotiza por clase o solo por peso y volumen. Si es lo segundo, se muestra densidad sin clase |
| 2 | **«LTL transit times from California to Florida»**: guía de Expedited/Regular/Economy | Intención directa, plazos propios ya aprobados | Nada nuevo |
| 3 | **«Freight class explained for LTL shipments»** | 2.900/mes; enlaza a la calculadora y a la cotización | Misma confirmación del punto 1 |
| 4 | **«How to palletize a shipment for LTL»** | Servicio de paletizado; checklist práctico | Revisión de operaciones |
| 5 | **«Bill of lading for domestic LTL: what to check»** | Mucho volumen; útil para clientes actuales | Confirmar qué documento usa Pelham |
| 6 | **Guías por mercancía** (ropa y textil desde el Fashion District, calzado, autopartes, perfumes con la nota de materiales peligrosos), una al trimestre | Coinciden con las 12 categorías del formulario; long tail con intención de compra | Ejemplos reales aprobados por el cliente |

Ritmo recomendado: dos piezas al mes. Cada pieza en inglés y luego su traducción, con enlace a LTL o a cotización. Medir a los 30, 60 y 90 días en Search Console.

## 5. Otras mejoras sin depender del cliente

- Enlazar las páginas de sede desde los artículos que mencionan Miami u Orlando (por ejemplo, forwarders → `/locations/miami-fl/`).
- Añadir `FAQPage` solo donde ya hay preguntas visibles (sin inventarlas).
- Revisar la caché HTML de Sucuri (respuesta de 1,4 s).

## 6. Sigue pendiente del cliente

- Bell frente a Gardena.
- NAP de Miami y respuesta a sus reseñas.
- Ficha de Orlando.
- Horarios por sede.
- Acceso a las fichas de Google.
- Conectar Search Console y Analytics para tener la línea base.
