# Más keywords y más clientes: hoja de ruta SEO — 10 de diciembre de 2026

Contenido **1.22.6**. El tema no cambia (1.27.2).

## 1. Estado en producción (10/12/2026, contenido 1.22.5)

- **Texto único medio:** 59,4 % → **63,3 %**. Sedes: 18–32 % → **42–50 %**; `/services/` 20 % → **41 %**; `/locations/` 26 % → **52 %**.
- **Enlaces contextuales entrantes:** página LTL 16, cotización 21, artículos clave 12–13, sedes 6–8, `/services/` 5 y `/about/` 4 (antes 0).
- **Puntos flojos que quedaban:** la página FTL recibía solo 3 enlaces desde artículos y la de cross-docking 1. Ninguna página respondía a «cuánto tarda un envío de California a Florida».

## 2. Hecho en 1.22.6

### Guía nueva: tiempos de tránsito de California a Florida (EN y ES)

| | Inglés | Español |
|---|---|---|
| URL | `/news/california-to-florida-freight-transit-times/` | `/es/blog/tiempo-de-transito-de-california-a-florida/` |
| Title | California to Florida Freight Transit Times \| Pelham Services | Tiempo de tránsito de California a Florida \| Pelham Services |
| Keyword | shipping from california to florida time | cuánto tarda un envío de california a florida |

- **Demanda:**
  - autocompletado de Google: «shipping from california to florida time» y «… price»;
  - «ltl transit time»: 90 búsquedas/mes; «how long does ltl shipping take»: 30/mes (Google Ads, EE. UU., noviembre de 2026).
  - Ninguna página del sitio respondía a esto.
- **Contenido** (~500 palabras en inglés, ~590 en español), solo con datos de la oferta publicada:
  - respuesta breve;
  - tabla por nivel, con enlace a la cotización con el nivel preseleccionado;
  - plazos por ciudad: Miami y el sur de Florida, Orlando, y Tampa y Jacksonville como destinos;
  - qué cambia el plazo, LTL frente a FTL y lista para pedir un plazo.
- Se crea al entrar al administrador tras subir el zip; si ya existe, no se toca. Contenido: `data/article-transit-1.22.json`.

### Enlazado interno con anclas descriptivas

| Página | Enlaces nuevos |
|---|---|
| FTL (EN/ES) | LTL + guía de tránsito. Recibe ahora enlaces con el ancla «full truckload shipping from California to Florida» desde los artículos de pallet, cotización, recurrentes, LTL vs FTL, recargo de combustible y cross-docking |
| Cross-docking (EN/ES) | Enlaza a LTL y FTL. Recibe «cross-docking and palletizing services» desde los artículos de contenedores, cotización y transloading vs cross-docking |
| LTL | «Plazos por ciudad» → guía de tránsito |
| Guía de tránsito | Recibe enlaces de la página LTL, FTL, pallet, LTL vs FTL, agentes de carga, retrasos, proceso de Pelham, las sedes de Miami y Orlando y el hub de servicios |

### Pruebas (WordPress local, EN y ES)

- **Creación:** la guía se crea una sola vez y aparece el aviso en el administrador.
- **Etiquetas:** title con marca, description (147/146 caracteres), `lang`, hreflang recíproco, H1 y JSON-LD Article + BreadcrumbList.
- **Enlaces:** los de la versión española van a URL en español.
- **Visual:** la tabla se ve bien y la página no se desborda a 390 px; sin errores.

## 3. Lo siguiente, por impacto en clientes

| # | Acción | Keywords / motivo | Depende de |
|---|---|---|---|
| 1 | **Página «Cross-docking in Los Angeles»** (o reforzar `/services/transloading/` con la sede) | «cross dock los angeles ca», «cross docking warehouse in los angeles» (autocompletado); «transloading los angeles» 30/mes; «cross docking los angeles» 10/mes | **Que el cliente confirme que el cross-docking y el paletizado se hacen en Gardena.** Sin eso no se puede publicar como servicio local |
| 2 | **Sede de Gardena como transportista local** | «trucking companies in los angeles», «top trucking companies los angeles», «trucking companies in gardena ca» | Horario, fotos reales y servicios en la instalación |
| 3 | **«Dimensional weight vs freight class: how Pelham bills»** + mostrar el peso facturable en la calculadora | «freight class» 2.900/mes, «freight class calculator» 14.800, «freight density calculator» 1.600. Pelham no usa clase NMFC: es un diferencial | Confirmar las unidades del peso volumétrico (pendiente del brief) |
| 4 | **Guías por tipo de mercancía** (ropa del Fashion District, calzado, autopartes, perfumes con aviso de materiales peligrosos) | Long tail de compra («ship apparel from Los Angeles to Miami»…); coinciden con las 12 categorías del formulario | Casos reales y manejo confirmados por operaciones |
| 5 | **«How to palletize a shipment for LTL»** | «how to palletize a shipment» 50/mes; vende el servicio de paletizado | Revisión de operaciones |
| 6 | **Medición de conversiones** | Sin GA4 no se sabe qué páginas traen cotizaciones (ver [SEO-MEASUREMENT-PLAN.md](SEO-MEASUREMENT-PLAN.md)) | Cuenta de GA4 y decisión de consentimiento |
| 7 | **Publicaciones en el Perfil de Empresa** (una al mes, enlazando a una guía) | Refuerza la marca local y lleva tráfico a las guías | Acceso a las fichas |
| 8 | **Revisión de CTR** (pallet y recargo de combustible) | Cambios de title y description del 27/11 | Exportación de Search Console a mediados de diciembre |

No se recomienda abrir más páginas por ciudad (Tampa, Jacksonville…) sin contenido operativo real: serían duplicadas. Tampoco temas solo en español, por el bajo volumen en EE. UU.

## 4. Límite de datos

**Data for SEO** (error 402) y **OpenSEO** (0 créditos) están sin saldo desde el 09/12/2026. Con saldo se podría:
- sacar las keywords por las que posicionan Sterling y EDI y cruzarlas con las de Pelham (unos 2 × 100–300 créditos en OpenSEO);
- medir el volumen real de las ideas de la tabla 3, por ejemplo «ltl carriers florida» o «cross dock los angeles ca».
