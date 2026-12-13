# CLS móvil y correcciones del diagnóstico del 13/12: tema 1.27.3 / contenido 1.22.7

Revisión del [diagnóstico SEO del 13/12/2026](https://claude.ai/artifact/PyxHjk5G58md1aHyyxkuPk) (otra sesión, solo lectura). Cada punto se verificó antes de cambiar nada. **El contenido 1.22.7 incluye la 1.22.6**, que aún no estaba subida (la guía de tiempos de tránsito daba 404 en producción).

## 1. CLS 0,826 en móvil: confirmado y corregido (tema 1.27.3)

**Causa.**
- En móvil, el menú se oculta con `.has-js #site-navigation`, y la clase `has-js` la añadía `site.js`, que se carga al final de la página.
- Sin esa clase, la cabecera mide **799 px**, con el menú desplegado; con ella, **63 px**.
- Si el navegador pinta antes de ejecutar `site.js`, que es lo que ocurre en PageSpeed Insights, el contenido salta unos 736 px. Eso da el CLS de 0,826, igual en todas las páginas.
- En otras condiciones el script llega antes del primer pintado y el CLS es 0. Por eso Lighthouse en local y nuestra medición previa daban 0.

**Corrección.** Un script en línea de una línea justo al abrir `<body>` (`wp_body_open`) añade `has-js` antes de que se lea la cabecera. `site.js` la sigue añadiendo, sin efecto. Si JavaScript está desactivado, el menú sigue visible, que es lo accesible.

**Pruebas.**
- **Primer pintado simulado** (bloqueando `site.js`):
  - producción: `has-js` falso, cabecera 799 px, menú visible;
  - con la corrección: `has-js` verdadero, cabecera 63 px, menú oculto.
- **Menú móvil:** abre con el botón y cierra con Esc. Sin errores de JavaScript.
- **Lighthouse 12 móvil (local):** CLS 0.

Tras subirlo, comprobar con PageSpeed Insights, cuya cuota diaria estaba agotada el 13/12.

## 2. Otros defectos encontrados y corregidos

| Defecto | Dónde | Corrección |
|---|---|---|
| El enlace «Open directions» enviaba a Google Maps la dirección sin separación entre líneas (`…80th StDoor 16…`, `…BlvdGardena, CA…`) | Las tres sedes, contacto y mapas (contenido) | `pelham_map_query()` une las líneas con comas: «8005 NW 80th St, Door 16 to 30 Suite #1, Miami, FL 33166» |
| `og:locale` = `en` | Todas las páginas en inglés (contenido) | `pelham_locale_tag()` devuelve `en-US`; `og:locale` pasa a `en_US`. También el `inLanguage` del schema |
| Descripciones «Draft notice…» y «Draft privacy notice…» | `/cookie-policy/` y `/privacy-notice/` (tema) | Descripciones definitivas en `pelham_description_overrides()` |

**Pendiente del cliente (no se toca):** `/es/politica-de-cookies/` **muestra en la página** la nota «Borrador del aviso para revisión de la empresa. Confirme la retención, el alojamiento y los requisitos aplicables…». Indica que los textos legales no están aprobados. La empresa debe revisarlos y aprobarlos; después se retira la nota.

## 3. Los demás puntos del diagnóstico

| # | Punto | Verificación | Decisión |
|---|---|---|---|
| 1 | Search Console no conectado | pelhamservices.com no está en esa cuenta de Google, pero **sí existe en otra**: el usuario exportó sus datos el 26/11 (ver [SEO-GSC-Y-BACKLINKS-2026-11.md](SEO-GSC-Y-BACKLINKS-2026-11.md)) | Dar acceso a la cuenta de trabajo como usuario de la propiedad existente, en vez de crear otra |
| 3 | Fichas de Miami y Orlando | Confirmado: en la web solo Gardena enlaza su ficha. La de Miami existe con otra dirección y teléfono; la de Orlando no se encontró | Pendiente del cliente (NAP de Miami, elegibilidad de Orlando). Ver [SEO-LOCAL-AUDIT-PLAN-2026-11.md](SEO-LOCAL-AUDIT-PLAN-2026-11.md) |
| 4 | Páginas por ruta | Las sedes de Miami y Orlando ya tienen bloques «Freight from California to Miami/Orlando» y la guía 1.22.6 da plazos por ciudad | **Decisión del usuario** (sección 4) |
| 5 | Sedes cortas, sin mapa ni horario | 250–350 palabras tras 1.22.5. No hay horario publicado | Horario: lo da el cliente. **No se embebe Google Maps**: deja cookies de Google y la política dice que solo se usan las necesarias. El enlace a Maps ya funciona bien |
| 6 | Cambiar `/services/freight-consolidation/` y `/services/dedicated-transport/` | — | **No recomendado.** Ya están indexadas y reciben enlaces y clics (FTL: 3 clics en Search Console). Las palabras de la URL pesan muy poco frente al riesgo y al tiempo de la redirección |
| 7 | Caché «LiteSpeed» y 6 URL lentas | El sitio está detrás de Sucuri (`server: Sucuri/Cloudproxy`); la respuesta del servidor, ~1,4 s, ya estaba anotada | Revisar la caché HTML de Sucuri y del hosting (lo hace quien gestiona el hosting) |
| 8 | Directorios | — | Ver [BACKLINKS-PLAN-2026-12.md](BACKLINKS-PLAN-2026-12.md) |
| 9 | 13 títulos de más de 60 caracteres | Decisión de la 1.27.1: sufijo «\| Pelham Services» con un máximo de 66 caracteres. Google corta por píxeles y lo que se corta es la marca, al final | Se mantiene |
| 10 | 26 KiB de CSS sin usar | Lighthouse local: rendimiento 96–97 en móvil | Prioridad baja |
| — | naicslist sitúa a Pelham Services CA Corp en Paramount, CA 90723 | No figura en ningún dato del proyecto | **Preguntar al cliente** si es una dirección antigua o la dirección legal. Si es antigua, corregirla en ese directorio; si es la legal, usarla solo en D&B y BBB |
| — | Data for SEO y OpenSEO sin saldo | Confirmado | Sin datos de posiciones ni de volúmenes nuevos hasta recargar |

## 4. Páginas por ruta: la decisión

**A favor:**
- WARP, FreightCenter y Freight Sidekick tienen una página por trayecto («Los Angeles to Miami»).
- Pelham puede hacerlas más creíbles: instalación propia en destino y plazos propios.

**En contra:**
- La estrategia de octubre desaconseja páginas por ciudad «cambiando solo el nombre».
- Para Tampa, Jacksonville o West Palm Beach no hay datos operativos propios: sin sede, el texto sería el de la página LTL con otra ciudad.

**Propuesta intermedia:**
- **Los Angeles → Miami** y **Los Angeles → Orlando:** reforzar las páginas de sede como páginas de ruta (cambiando el title, con tu aprobación) o crear dos páginas nuevas que enlacen a la sede.
- **Tampa y Jacksonville:** quedan en la guía de tránsito hasta que Search Console muestre impresiones para esas rutas.

## Instalación

1. Hacer una copia de seguridad.
2. Subir y reemplazar `pelham-modern-1.27.3.zip` y `pelham-content-1.22.7.zip`.
3. **Entrar una vez al administrador:** se publica la guía de tiempos de tránsito (de la 1.22.6).
4. Vaciar la caché de Sucuri.
5. Repetir PageSpeed Insights en móvil para la portada y la página LTL; el CLS esperado es menor de 0,1.
