# Kit de altas en directorios — Pelham Services (Gardena)

Fecha: 27 de diciembre de 2026. Es la fuente única de los datos que se copian en cada directorio. Si un dato no está aquí, **no se inventa**: se deja en blanco o se pregunta.

## 0. Auditoría previa de citas (27/12/2026)

He buscado «Pelham Services» en Google/BBB/Yelp/Yellow Pages/Manta/ZoomInfo/FMCSA:

- **No aparece ninguna ficha** de Pelham Services en los directorios principales. Se parte de cero, así que no hay que corregir ni fusionar duplicados (pero se comprueba igualmente en cada sitio antes de crear, por si existe un perfil generado automáticamente que haya que **reclamar** en vez de crear).
- **naicslist.com** sitúa a PELHAM SERVICES CA CORP en **7110 Jackson St, Paramount, CA 90723**, NAICS 488510 (organización del transporte de mercancías), ~12 empleados. Es la dirección legal o antigua: **pendiente de que el cliente la confirme**. Mientras tanto no se usa en ningún alta. D&B y BBB pueden tener esa dirección registrada; si al reclamar aparece, se para y se pregunta.
- **FMCSA:** no encuentro un USDOT a nombre de Pelham Services CA Corp. Con el NAICS 488510 es probable que operen como bróker/agente con número **MC**, no como transportista con camiones propios. Hay que pedir al cliente su USDOT/MC antes de CarrierSource y FleetDirectory.

## 1. NAP canónico (solo Gardena en esta fase)

| Campo | Valor exacto |
|---|---|
| Nombre comercial | **Pelham Services** |
| Razón social (solo donde se pida) | Pelham Services CA Corp |
| Dirección | 249 East Redondo Beach Blvd |
| Ciudad / estado / CP | Gardena, CA 90248 |
| País | United States |
| Teléfono | (323) 201-4995 |
| Web (sin UTM) | https://pelhamservices.com/ |
| Correo público | info@pelhamservicesca.com |
| Horario | **Copiar exactamente el del Perfil de Empresa de Google.** Si no tiene, dejar en blanco |
| Facebook | https://www.facebook.com/profile.php?id=61556624532644 |
| LinkedIn | https://www.linkedin.com/company/108392574 |
| Logo | https://pelhamservices.com/wp-content/themes/pelham-modern/assets/pelham-logo.png (o el archivo original del cliente) |
| Google Maps | https://www.google.com/maps?cid=10431901153798144411 |

**Miami y Orlando: no se dan de alta** hasta que el cliente confirme su NAP (Miami tiene dos direcciones y dos teléfonos en circulación).

Formato: escribir «East», no «E.»; «Blvd» siempre igual; nada de «Inc», «LLC» ni palabras clave añadidas al nombre.

## 2. Enlaces con UTM (uno por directorio)

Ficha local → página de la sede. Perfil de empresa sin sede → portada.

```
https://pelhamservices.com/locations/gardena-ca/?utm_source=<directorio>&utm_medium=referral&utm_campaign=citations
https://pelhamservices.com/?utm_source=<directorio>&utm_medium=referral&utm_campaign=citations
```

`<directorio>` en minúsculas y sin espacios: `bing`, `apple`, `yelp`, `bbb`, `dnb`, `foursquare`, `yellowpages`, `manta`, `crunchbase`, `zoominfo`, `clutch`, `thomasnet`, `hotfrog`, `alignable`, `chamberofcommerce`, `nextdoor`.

Excepción: en Bing Places, Apple Business Connect y Foursquare va la URL de la sede **sin UTM** si el campo la rechaza.

## 3. Descripciones

**Corta (≤ 160 caracteres)**
> LTL and full truckload freight from Los Angeles to Florida. Pallet shipping, cross-docking and transloading from our Gardena, CA facility.

**Media (≤ 300 caracteres)**
> Pelham Services moves palletized LTL and full truckload freight from Los Angeles to Florida businesses. From our Gardena, CA facility we offer Expedited, Regular and Economy LTL service levels, plus cross-docking, transloading and palletizing.

**Larga (≤ 750 caracteres)**
> Pelham Services is a California-to-Florida freight company based in Gardena, CA, in the Los Angeles area. We move palletized LTL and full truckload freight for businesses shipping from Southern California to Miami, Orlando and the rest of Florida. Choose the LTL service level that fits your timeline — Expedited (about 3 days to South Florida), Regular (about 7) or Economy (about 10); transit times are estimates. Our Gardena facility also handles cross-docking, transloading and palletizing for domestic trucking. Real people, clear communication and freight that moves forward. Request a quote at pelhamservices.com.

**Español (solo si el directorio admite segundo idioma)**
> Pelham Services transporta carga LTL consolidada y camión completo desde Los Angeles hasta Florida. Desde nuestra instalación de Gardena, CA, ofrecemos cross-docking, transloading y paletizado.

## 4. Categorías (por orden de preferencia)

1. Freight Shipping & Trucking Service / Trucking Company
2. Freight Forwarding Service (solo si no existe la anterior)
3. Logistics Service
4. Transportation Service
5. Secundarias, si caben: Shipping Service · Warehouse (solo si el directorio la usa para cross-docking)

Evitar «Moving Company» y «Courier».

## 5. Servicios y palabras clave (campos de servicios/etiquetas)

LTL freight · Full truckload (FTL) · Pallet shipping · Los Angeles to Florida freight · Cross-docking · Transloading · Palletizing · Expedited LTL

Área de servicio: Los Angeles County, Orange County, Inland Empire (origen) → Florida (destino).

## 6. Reglas de seguridad para cada alta

1. **Cuenta:** siempre con un correo del cliente (idealmente `marketing@` o `info@pelhamservicesca.com`), nunca con un correo personal ni de la agencia. Contraseña en el gestor de contraseñas del cliente y 2FA si el sitio lo ofrece.
2. **Buscar antes de crear.** Si ya existe un perfil, se **reclama**; nunca se crea un duplicado.
3. **Nada de pago.** Se rechazan todas las mejoras, pruebas gratuitas que piden tarjeta y «paquetes de visibilidad». Si un paso exige tarjeta, se para.
4. **Verificaciones:** las llamadas, SMS, postales o correos de verificación los atiende el cliente. Si el sitio llama al 323-201-4995, avisar antes a la oficina.
5. **Sin reseñas incentivadas** ni reseñas escritas por nosotros.
6. **Nada de Miami ni Orlando**, ni la dirección de Paramount, hasta que el cliente confirme.
7. **Una sesión, un directorio:** se termina y se anota en `prospectos.csv` (estado, fecha, URL del perfil, cuenta usada, pendiente de verificación sí/no) antes de pasar al siguiente.
8. **Captura** de la ficha publicada o del formulario enviado, guardada con el nombre `AAAA-MM-DD-<directorio>.png`.

## 7. Orden de la tanda 1 (Gardena, gratis)

| # | Directorio | Acción | Verificación |
|---|---|---|---|
| 1 | Bing Places | Importar desde Google Business Profile | Automática si se importa |
| 2 | Apple Business Connect | Reclamar/crear la ubicación de Gardena | Teléfono o documento |
| 3 | Foursquare (alimenta MapQuest) | Reclamar/crear | Teléfono |
| 4 | Yelp for Business | Crear la ficha de Gardena | Teléfono |
| 5 | BBB (perfil gratuito) | Solicitar perfil | Revisión manual de BBB |
| 6 | Yellow Pages (Thryv) | Alta gratuita (alimenta Superpages y DexKnows) | Teléfono |
| 7 | Manta | Alta gratuita | Correo |
| 8 | Crunchbase | Crear perfil de organización | Correo con dominio propio |
| 9 | Hotfrog · Chamberofcommerce.com · Alignable | Alta gratuita | Correo |
| 10 | D&B D-U-N-S | Consultar si ya tiene D-U-N-S; si no, solicitarlo | Lo hace el cliente con los datos legales |

Pendientes del cliente (no se tocan en la tanda 1): CarrierSource y FleetDirectory (USDOT/MC), ZoomInfo y Clutch (requieren correo corporativo y referencias), asociaciones (presupuesto).
