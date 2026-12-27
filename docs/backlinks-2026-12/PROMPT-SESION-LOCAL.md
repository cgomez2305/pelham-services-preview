# Prompt para la sesión local (Claude Desktop + Claude in Chrome, con Remote Control)

Cómo abrirla:

1. En el PC, crea una carpeta normal (no oculta), por ejemplo `Documentos\pelham-backlinks`, y copia dentro `KIT-ALTAS.md` y `prospectos.csv`.
2. Abre Claude Desktop → Claude Code en esa carpeta (o `claude remote-control` en una terminal dentro de ella para seguirla desde el móvil o la web).
3. Activa la extensión **Claude in Chrome** y abre Chrome con un perfil en el que estés conectado a **info@pelhamservicesca.com**, el correo dueño de todas las fichas.
4. Pega el prompt de abajo.

---

```
Vas a dar de alta a Pelham Services (sede de Gardena, CA) en directorios de empresas para mejorar sus citas locales y enlaces. Trabaja con Claude in Chrome en mi navegador.

Lee primero KIT-ALTAS.md: es la única fuente de datos. No inventes nada que no esté ahí (horario, año de fundación, número de empleados, USDOT…): si un campo es obligatorio y no hay dato, para y pregúntame.

Reglas:
- Un directorio cada vez, en el orden de la sección 7 del kit (tanda 1). Antes de empezar cada uno, dime cuál es y espera mi «sí».
- Todas las cuentas se crean con info@pelhamservicesca.com. Nunca uses otro correo.
- Busca primero si ya existe un perfil de Pelham Services. Si existe, reclámalo; no crees duplicados.
- Usa el NAP exacto del kit (solo Gardena). Nunca Miami, Orlando ni la dirección de Paramount.
- Usa el enlace con UTM del directorio correspondiente (sección 2) y la descripción de la longitud que admita el campo (sección 3).
- No aceptes ningún plan de pago, prueba con tarjeta ni «upgrade». Si un paso pide tarjeta, para.
- Yo escribo las contraseñas, hago los inicios de sesión y atiendo las verificaciones por teléfono, SMS o correo. Cuando llegues a uno de esos pasos, para y avísame.
- Antes de pulsar el botón final de publicar o enviar, enséñame un resumen de lo que vas a enviar y espera mi «sí».
- Al terminar cada directorio: haz una captura (AAAA-MM-DD-<directorio>.png en esta carpeta) y actualiza su fila en prospectos.csv (estado = Enviado / Publicado / Pendiente de verificación, responsable, y en requisito_o_nota la URL del perfil y la fecha).
- Si una web muestra un captcha, un error o algo raro, para y pregúntame; no lo intentes rodear.

Empieza por el número 1 (Bing Places, importando desde Google Business Profile).
```

---

Al terminar la tanda, sube `prospectos.csv` actualizado y las capturas al repositorio (o pásamelos en la sesión de SEO) para revisar las fichas publicadas y medir los dominios enlazantes nuevos.
