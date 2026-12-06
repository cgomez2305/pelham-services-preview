# Texto único por URL y enlazado interno — 6 de diciembre de 2026

Contenido **1.22.5** (`inc/unique-content-1.22.php`). Tema sin cambios (1.27.2).

## Método

- Las 56 URL del sitemap de producción, descargadas el 06/12/2026.
- Texto visible por zona (`header`, `nav`, `main`, `footer`) en tejas de 6 palabras.
- **% único:** tejas de la página que no aparecen en ninguna otra URL (mismo criterio que Siteliner).
- **Enlace contextual:** enlace interno dentro de `main` y fuera de un `nav`. No cuentan el menú ni el pie.

## Diagnóstico en producción

**Media del sitio: 59,4 % único.** Los artículos rondan el 71–78 %. Los peores eran las páginas con poco texto propio y bloques repetidos:

| URL | % único | Palabras en `main` |
|---|---:|---:|
| /locations/miami-fl/ | 18,5 | 116 |
| /services/ | 20,2 | 219 |
| /locations/orlando-fl/ | 20,7 | 111 |
| /es/servicios/ | 21,2 | 270 |
| /es/ubicaciones/orlando/ | 23,8 | 228 |
| /es/ubicaciones/miami/ | 25,3 | 231 |
| /locations/ | 26,4 | 69 |
| /locations/gardena-ca/ | 26,5 | 120 |
| /es/ubicaciones/ | 29,4 | 77 |
| /es/ubicaciones/gardena-los-angeles/ | 31,7 | 239 |

Causas:
- **Sedes en inglés:** ~115 palabras propias; el resto es cabecera, pie y las tarjetas de plazos, iguales en las tres sedes.
- **Sedes en español:** un párrafo genérico idéntico en las tres («Consulte el envío… No dé por sentados los horarios…»).
- **Índices de servicios y ubicaciones:** solo tarjetas que se repiten en la portada y en About.

**Enlazado interno:**
- `/services/`, `/es/servicios/`, `/about/`, `/es/nosotros/` y la portada recibían **0 enlaces contextuales**, solo del menú.
- Cada sede recibía 4, todos de los listados de sedes. Ningún artículo que habla de Miami, Orlando o Los Ángeles enlazaba a su sede.
- Las sedes solo enlazaban a los tres servicios.

## Cambios (se añaden al mostrar la página; la base de datos no cambia)

1. **Bloque propio por sede (EN y ES).** Sustituye a la sección de plazos de 1.22.0. Ninguna frase se comparte entre las tres sedes:
   - **Gardena:** punto de partida en Los Ángeles. Checklist: ZIP, pallets y medidas (con la calculadora de la cotización), tipo de mercancía, fecha y recogida o entrega. Guías: cotización, coste de un pallet, transbordo de contenedores y envíos recurrentes.
   - **Miami:** extremo del sur de Florida, la única instalación a la que llegan los tres niveles, y entregas a agentes de carga en su dirección nacional. Checklist: empresa receptora, datos del agente de carga, fecha límite y horario. Guías: agentes de carga, pallet, LTL vs FTL.
   - **Orlando:** centro de Florida, fuera de la zona Expedited (solo Regular y Economy), y la alternativa FTL para fechas estrictas. Checklist: ZIP, nivel según el plazo, reposición recurrente y horario. Guías: recurrentes, LTL vs FTL, recargo de combustible.
   - **Las tres:** enlaces a Servicios, a la red, a About y a Contacto.
2. **Español:** se omite al mostrarlo el párrafo genérico repetido en las tres sedes. Sus enlaces y su advertencia están en el bloque nuevo.
3. **`/services/` y `/es/servicios/`:** tabla «¿Qué servicio se ajusta a su envío?» (LTL, FTL, cross-docking), con lo que cubre cada uno, el tránsito y la guía de cada decisión. Además, enlaces a la guía de cotización y a «A quién servimos».
4. **`/locations/` y `/es/ubicaciones/`:** «Cómo funciona la red», con la función de cada sede en la ruta y la aclaración de que Tampa y Jacksonville son destinos, no sedes.
5. **Artículos y página LTL → sedes:** una línea con enlace a la sede o a la página correspondiente:
   - agentes de carga en Miami → Miami;
   - coste de un pallet y envíos recurrentes → las tres sedes;
   - cotización y transbordo de contenedores → Gardena;
   - LTL vs FTL y cross-docking → Servicios;
   - proceso de Pelham → About y la red;
   - página LTL → las tres sedes, con lo que cubre cada una.

Todo el texto sale de la oferta y las guías ya publicadas: plazos, cobertura de Expedited, 1–7 pallets, entrega nacional a agentes de carga, destinos que no son sedes. No se publican horarios, servicios por sede ni datos sin confirmar.

## Resultado medido (WordPress local, mismas URL, antes → después)

| URL | % único | Palabras en `main` |
|---|---|---|
| /services/ | 20,5 → **55,4** | 15 → 152* |
| /locations/gardena-ca/ | 18,2 → **51,8** | 40 → 249 |
| /locations/orlando-fl/ | 14,1 → **44,1** | 43 → 221 |
| /locations/miami-fl/ | 13,8 → **43,2** | 48 → 250 |
| /locations/ | 27,0 → **52,9** | 68 → 192 |
| /es/ubicaciones/ | 29,6 → **54,3** | 76 → 209 |
| /es/ubicaciones/gardena-los-angeles/ | 27,2 → **47,8** (antes de quitar el párrafo repetido) | 149 → 380 |
| /es/servicios/ | 21,5 → **40,3** | 270 → 413 |
| /es/ubicaciones/miami/ | 23,8 → **42,0** (ídem) | 157 → 392 |
| /es/ubicaciones/orlando/ | 21,2 → **39,4** (ídem) | 155 → 352 |

\* La página local de Servicios tiene menos texto que la de producción.

**Media local: 54,0 % → 59,8 %.** El resto del porcentaje compartido es la cabecera y el pie (unas 170 palabras con las tres direcciones, que se mantienen por el NAP).

**Enlaces contextuales entrantes (local):**
- `/services/` 0 → 3; `/es/servicios/` 0 → 5;
- `/about/` 0 → 3; `/es/nosotros/` 0 → 4;
- `/locations/` 1 → 4; `/es/ubicaciones/` 1 → 5;
- sedes en español: 2–4 → 6–7.

En producción las sedes inglesas también recibirán los enlaces de los artículos en inglés, que en local tienen otras URL.

**Comprobaciones:**
- Los enlaces del español van a URL en español.
- Los 57 destinos nuevos responden bien en producción; en local, `/who-we-serve/` y `/news/…` redirigen o no existen porque el sitio local tiene otra estructura.
- Sin desbordes a 390 px; la tabla se desplaza dentro de su caja.
- Sin errores de JavaScript. `php -l` sin errores. El zip sigue sin archivos `.js`.

## Instalación

Subir y reemplazar `pelham-content-1.22.5.zip` y vaciar la caché de Sucuri. El tema no cambia.
