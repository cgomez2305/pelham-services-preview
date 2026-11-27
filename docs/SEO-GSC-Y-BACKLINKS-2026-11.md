# Search Console y enlaces rotos — 26 de noviembre de 2026

Fuentes:
- exportación de Search Console «Rendimiento en la Búsqueda», web, del 11 al 24 de noviembre de 2026 (antes no hay datos en la propiedad);
- Data for SEO Backlinks: páginas de pelhamservices.com con enlaces externos, consultado el 26/11/2026.

## 1. Search Console: dónde estamos

**Totales:** 29 clics, 1.024 impresiones, CTR 2,8 % y posición media de unos 15. Las impresiones diarias pasan de ~20 a 100–120 en dos semanas. Google empieza a mostrar la web nueva.

| Grupo de consultas* | Impresiones | Lectura |
|---|---:|---|
| Definiciones LTL / FTL (inglés y sobre todo español) | 119 | Llegan a los artículos «LTL vs FTL». El español (`/es/blog/diferencia-entre-ltl-y-ftl/`, 179 impresiones, posición 25,7) se muestra mucho en España, México y Latinoamérica: no es mercado de Pelham |
| Recargo de combustible (fuel surcharge, FSC) | 74 | `/news/how-a-freight-fuel-surcharge-works/`: 121 impresiones, posición 29. Su versión en español está en la posición 5,7. Es la principal oportunidad informativa |
| Marca («pelham services», «pelham florida»…) | 39 | «pelham services»: 9 clics y posición 1,5. La portada se lleva 19 de los 29 clics |
| Irrelevantes (residuos en bidones o químicos por FTL, «desde el puerto de LA/Long Beach») | 30 | Pelham no ofrece transporte de residuos ni recogida en puerto. No se persiguen |
| Direcciones de las sedes («9777 satellite blvd», «8005 nw 80th st») | 13 | Gente que busca la dirección: llega a las páginas de ubicación. Confirma que hay que mantener el NAP coherente |

\* Solo consultas visibles en la exportación (316 de 1.024 impresiones; Google oculta las consultas poco frecuentes).

**Páginas con señal:**
- `/services/dedicated-transport/` (FTL): 42 impresiones, 3 clics, posición 25,6.
- `/news/pallet-shipping-cost-california-to-florida/`: 48 impresiones, posición 6,8 y solo 1 clic. Su title o description no convence.
- `/news/freight-delivery-to-forwarders-in-miami/`: 2 clics, posición 7.
- `/locations/miami-fl/`: 1 clic, posición 6,2.

**URL antiguas** que aún aparecen (`?page_id=…`, `?p=…`, `?cat=…`, `/contact-us/`, `/contact-information/`, `/news/hello-world/`, `/news/tag/news/`): todas redirigen con 301 al destino nuevo y saldrán solas del informe.

### Defecto encontrado y corregido (contenido 1.22.3)

`/?p=98`, `/?p=95` y `/?p=1` llegaban al artículo correcto, pero con **dos saltos**: primero la redirección de idioma (`i18n.php`) los mandaba a la URL antigua del artículo heredado y de ahí a la nueva. Ambas redirecciones tenían prioridad 1 en `template_redirect` y la de idioma se registraba antes. La de URL heredadas (`seo-migration.php`) pasa a prioridad 0: ahora es un solo 301.

## 2. Enlaces rotos: no hay nada que recuperar

Data for SEO lista 142 URL de pelhamservices.com con enlaces externos:

| Tipo | URL | Qué son |
|---|---:|---|
| Portada (https, http, www) | 3 | 78 dominios enlazan a la portada; puntuación de spam del enlace 57/100 |
| Parámetros antiguos (`?p=`, `?page_id=`, `?cat=`, `?author=1`…) | 14 | Sin enlaces externos (0 dominios). Ya redirigen |
| **«Rotas» (404)** | **125** | **Todas en `staging.pelhamservices.com/LoginPage/tabid/132/ctl/SendPassword/…?returnurl=…`** |

Las 125 páginas «rotas» **no son páginas de Pelham**. Son una vieja página de recuperación de contraseña de DotNetNuke (el sistema que usaba otra web en ese subdominio). Los spammers la usaron como **redirección abierta**: `returnurl=` apuntaba a casinos rusos, visados falsos, pastillas, sitios para adultos, etc.

**Conclusión: no se redirige ninguna.** Redirigirlas pasaría las señales de spam a la web real. Lo correcto es que sigan devolviendo 404 (ya lo hacen) y que Google las olvide.

**Recomendación (la decide el cliente o quien gestione el DNS):** `staging.pelhamservices.com` aún apunta al servidor antiguo (209.59.190.20, IIS), fuera de GoDaddy y de Sucuri. Si ya no se usa, **borrar ese registro DNS**. No hace falta un *disavow*: Google ignora este tipo de enlaces por sí solo.

## 3. Qué haría ahora, por impacto en el negocio

1. **Artículo de recargo de combustible** (74+ impresiones, posición 29): reforzar en inglés la respuesta a «what is a fuel surcharge / FSC in trucking / how is it calculated», con el método general (índice de diésel) y sin publicar porcentajes de Pelham. Es tráfico informativo; aporta visibilidad de marca, no tantas cotizaciones.
2. **Coste de un pallet** (posición 6,8, CTR 2 %): revisar el title y la description para mejorar el CTR. Es la consulta con más intención de compra que ya está en primera página.
3. **FTL**: aparece por consultas de puerto y residuos que no encajan. Reforzar en la página el corredor LA → Florida y el tipo de carga real.
4. No invertir en las búsquedas en español de fuera de EE. UU.: son impresiones sin valor comercial.

## 4. Aplicado en tema 1.27.2 / contenido 1.22.4 (27/11/2026)

| Página | Cambio | Motivo |
|---|---|---|
| `/news/pallet-shipping-cost-california-to-florida/` | Nueva description: «Pelham bills 1–7 pallet LTL on actual or dimensional weight, whichever is greater. See the formula, a 48×40×60 in example and 3-, 7- and 10-day options.» El title no cambia. | Posición 6,8 con 1 clic en 48 impresiones. La description anterior era genérica; la nueva dice lo que solo esta página ofrece frente a los comparadores (cómo cobra Pelham, con ejemplo). |
| `/es/blog/cuanto-cuesta-enviar-un-pallet-de-california-a-florida/` | Misma idea en español (150 caracteres). | Posición 6,4 con 1 clic en 24 impresiones. |
| `/news/how-a-freight-fuel-surcharge-works/` | Title «What Is a Fuel Surcharge (FSC) in Trucking? \| Pelham Services» (antes «Understanding fuel surcharges in a freight quote»), nueva description y un párrafo con la fórmula general por milla y un ejemplo marcado como tal. URL y H1 sin cambios. | 74+ impresiones de «what is a fuel surcharge», «fsc meaning» y «how to calculate fuel surcharge» en posiciones 20–90. Google responde a esa pregunta con la fórmula por milla, que el artículo nombraba sin explicar. No publica ningún porcentaje de Pelham. |

No se tocó la página FTL: sus impresiones vienen de consultas que Pelham no atiende (puertos, residuos).

Los cambios se aplican al mostrar la página (`pelham_title_overrides()` y `pelham_description_overrides()` en `inc/seo.php`, e `inc/fuel-formula-1.22.php`); la base de datos no cambia. Revisar en Search Console a las 3–4 semanas: CTR del artículo del pallet y posición de las consultas de fuel surcharge.
