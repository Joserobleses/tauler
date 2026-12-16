# Auditoría técnica y mejoras aplicadas — Tauler

**Fecha:** 16 de diciembre de 2026  
**Ámbito:** internacionalización, tema visual, páginas legales públicas configurables, seguridad (OWASP) y accesibilidad (WCAG 2.1 AA / UNE-EN 301549 / Llei 13/2014).

---

## 1. Resumen ejecutivo

Se han aplicado directamente en el código las mejoras acordadas:

1. **Pantalla de acceso/landing traducida por completo** a los cinco idiomas (`es`, `ca`, `eu`, `gl`, `en`), incluidos `title`, meta descripción, `hreflang`, etiquetas ARIA, placeholders y selector de idioma.
2. **Panel interno re-tematizado** con la estética editorial-tech del acceso (tokens, tipografías autoalojadas, topbar, sidebar, botones, tarjetas, tablas, calendario y modales), sustituyendo iconos emoji por SVG accesibles en las pantallas actualizadas.
3. **Páginas legales públicas configurables** (`aviso legal`, `privacidad`, `cookies`, `accesibilidad`) en los cinco idiomas, con datos reales del titular configurables desde Administración o variables de entorno. **No se ha inventado ningún dato identificativo**: mientras no se configuren, se muestra un aviso y marcadores `[pendiente de configurar]` traducidos.
4. **Endurecimiento de seguridad**: CSP con nonce y `script-src-attr 'none'`, eliminación de manejadores inline `on*`, sesión con caducidad por inactividad y absoluta, cookies endurecidas, CSRF, consultas preparadas nativas y Leaflet autoalojado.
5. **Correcciones de accesibilidad**: navegación por teclado en menús y calendario, estados ARIA, foco visible, contraste AA, enlaces de salto, estilos de impresión y etiquetado accesible de todos los controles de formulario detectados.

---

## 2. Internacionalización

### Landing / acceso
- Diccionarios `lang/landing_{es,en,ca,eu,gl}.php` completos: **204 claves por idioma, 0 claves ausentes, 0 sobrantes y 0 vacías**.
- Traducidos también `<title>`, `meta description`, `hreflang`, `aria-label`, placeholders y selector de idioma.

### Aplicación
- Diccionarios base + extras: `lang/{lang}.php` y `lang/{lang}_extra.php`.
- Cobertura actual:
  - `es`: **450 claves**
  - `ca`: **450 claves (0 ausentes)**
  - `en`, `eu`, `gl`: **335 claves (115 claves aún sin traducir)**. Las claves ausentes caen a español mediante el mecanismo de respaldo de `I18n`; no rompen la interfaz.
- Nuevas claves añadidas en los cinco idiomas para las correcciones de accesibilidad de esta última fase (`import_json_file_aria`, `chat_filter_aria`, `chat_message_aria`, `cv_delete_skill`, `cv_delete_language`) y para las secciones legales/Meet.

### Páginas legales
- `lang/legal_es.php` actúa como diccionario base (71 claves).
- `lang/legal_{ca,en,eu,gl}.php` sobrescriben las 71 claves en su idioma.
- `I18n::legal()` carga la base española y mezcla el idioma activo con caché por petición.
- Paridad comprobada: **71 claves en los 5 idiomas, 0 ausentes, 0 sobrantes, 0 vacías**.

---

## 3. Tema visual editorial-tech

- Paleta de organización alineada con el acceso:
  - primario `#1B4332`
  - secundario `#2D5A45`
  - acento `#E8C27A`
  - `--muted-2` ajustado a `#6B6B65` para contraste AA.
- Capa de re-tema añadida en `templates/partials/header.php` (tokens, tipografías `Inter Tight` y `JetBrains Mono` autoalojadas, topbar, sidebar, botones, tarjetas, tablas, calendario y modales).
- Helper `templates/partials/icons.php` con iconos SVG inline; los emojis decorativos se sustituyeron en las pantallas revisadas (dashboard, agenda, chat, CV, etc.).
- Página legal y login comparten la misma paleta, tokens y fuentes autoalojadas.

---

## 4. Páginas legales públicas configurables

### Rutas y acceso
- Rutas públicas:
  - `/legal` → redirige a `/legal/aviso`
  - `/legal/aviso`
  - `/legal/privacidad`
  - `/legal/cookies`
  - `/legal/accesibilidad`
- Accesibles sin sesión y también con sesión iniciada. La redirección de autenticación sólo aplica a `login` y `auth/login`; por tanto, un usuario logueado puede consultar las páginas legales y ve el enlace «Volver al panel».
- Enlaces legales añadidos en el pie de la landing/acceso y en la sección «Legal y accesibilidad» del sidebar del panel.

### Plantilla y contenidos
- `templates/legal/index.php`: página independiente con cabecera, selector de idioma, pestañas de documentos, índice lateral, secciones, aviso de datos pendientes, pie con enlaces legales y estilos de impresión / movimiento reducido.
- Incluye `title`, meta descripción, canonical, `hreflang` para los cinco idiomas y `x-default`, `lang` correcto en `<html>` y script con nonce CSP.
- Marcos normativos contemplados en los textos: RGPD/LOPDGDD, LSSI-CE, Reglamento (UE) 2024/1689 (EU AI Act), Llei 13/2014 d'accessibilitat i Decret 56/2009, y Llei 19/2014 cuando el titular sea entidad del sector público.

### Datos del titular
- Orden de resolución (`legal_holder_data()` en `config/app.php`):
  1. `organization_settings` (guardado desde **Administración > Organización**)
  2. tabla `settings`
  3. variables de entorno `LEGAL_*`
- Valores vacíos se muestran como marcador pendiente traducido (`lang/legal_<lang>.php`, clave `pending_value`) y aparece un aviso `role="note"`.
- Los valores del titular se escapan con `e()` antes de interpolarlos. Se verificó que un valor malicioso como `<b>ACME & Co</b>` se renderiza como `&lt;b&gt;ACME &amp; Co&lt;/b&gt;`.

### Estado actual
- **Los datos reales del titular siguen pendientes de configurar.** No se han inventado razón social, NIF, domicilio, correo ni DPO. Hasta que se introduzcan, las páginas muestran el aviso y los marcadores pendientes.

---

## 5. Seguridad (OWASP)

### Cabeceras HTTP
- `Content-Security-Policy`:
  - `default-src 'self'`
  - `script-src 'self' 'nonce-...'`
  - `script-src-attr 'none'`
  - `style-src 'self' 'unsafe-inline'` (ver limitaciones)
  - `img-src 'self' data: https:`
  - `font-src 'self'`
  - `connect-src 'self' https://nominatim.openstreetmap.org`
  - `frame-src 'self' https://meet.jit.si https://wbo.ophir.dev https://www.youtube-nocookie.com`
  - `frame-ancestors 'self'`, `base-uri 'self'`, `form-action 'self'`, `object-src 'none'`
- `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, `X-XSS-Protection: 0`, `Cross-Origin-Opener-Policy: same-origin`, `Cross-Origin-Resource-Policy: same-origin`, HSTS bajo HTTPS.
- `Permissions-Policy` acotada a lo necesario: `geolocation=(self)`, `microphone=(self "https://meet.jit.si")`, `camera=(self "https://meet.jit.si")`. Se corrigió una versión inicial que bloqueaba cámara/micro y geolocalización, lo que habría impedido usar Jitsi Meet y el mapa de citas.

### Eliminación de manejadores inline
- Se eliminaron todos los atributos `on*` de las plantillas (`0` restantes).
- Comportamientos delegados en `templates/partials/footer.php`: `data-confirm`, `data-autosubmit`, `data-nav-base`, `data-toggle-pwd`, `data-print`, `data-preview`, `data-calendar-day`.
- Las plantillas independientes (`login.php`, `legal/index.php`, `meet/room.php`, `cv/view.php`) incluyen su propio script con `nonce`.

### Sesiones
- Cookies sólo con `HttpOnly`, `SameSite=Lax`, `Secure` bajo HTTPS, `session.use_strict_mode=1`, `use_only_cookies=1`, `use_trans_sid=0`.
- Caducidad por inactividad (`SESSION_IDLE_TIMEOUT`, por defecto 1800 s) y duración máxima absoluta (`SESSION_ABSOLUTE_TIMEOUT`, por defecto 28800 s).
- Al caducar se limpia la sesión, se regenera el ID y se muestra un mensaje flash traducido en el login.
- Verificado mediante petición autenticada, manipulación de `last_activity` en el contenedor y redirección a login con flash de sesión caducada.

### Otros
- CSRF con token aleatorio de 32 bytes y `hash_equals` en formularios POST.
- PDO con `ATTR_EMULATE_PREPARES => false`; corregidos placeholders nombrados duplicados en `src/CvService.php` y `src/TaskNoteService.php`.
- Leaflet 1.9.4 autoalojado en `public/assets/vendor/leaflet/1.9.4/`.
- Corregidos avisos PHP detectados: `$phone` en `templates/cv/view.php`, variable `$app` y `$relatedOptions` en `src/Router.php::appointmentsForm()` / `templates/appointments/form.php`.

---

## 6. Accesibilidad

- Enlaces «Saltar al contenido» y estructura semántica con landmarks y jerarquía de encabezados.
- Un único `h1` por página en las vistas comprobadas.
- Foco visible en enlaces, botones, menús y celdas del calendario.
- Dropdown de acciones rápidas con teclado: `ArrowDown`, `ArrowUp`, `Home`, `End`, `Escape` y retorno de foco.
- Celdas del calendario enfocables y activables con `Enter`, actualizando el panel del día.
- Estados ARIA (`aria-expanded`, `aria-pressed`, `aria-current`, `aria-label`) y regiones/etiquetas traducidas.
- Iconos decorativos ocultos a lectores de pantalla (`aria-hidden="true"`, `focusable="false"`).
- Contraste revisado para AA; colores configurables por la entidad.
- Preferencia `prefers-reduced-motion` respetada y estilos específicos de impresión.
- **Etiquetado de formularios** (correcciones finales):
  - `dashboard.php`: input de archivo JSON con `aria-label`.
  - `chat/index.php`: filtro de conversaciones y campo de mensaje con `aria-label`.
  - `appointments/form.php`: textarea de notas con `aria-label`.
  - `admin/organization.php`: selectores de color con `aria-label`.
  - `cv/index.php`: ids y `<label for>` en experiencia, formación, competencias e idiomas; etiquetas visualmente ocultas (`.sr-only`) en los campos compactos; `aria-label` en botones de eliminar competencia/idioma.
- Auditoría automática de accesibilidad en 17 vistas del panel: **0 controles sin etiqueta, 0 enlaces/botones sin nombre accesible, 0 imágenes sin `alt`, 0 IDs duplicados y 1 `h1` por página**.

---

## 7. Verificación realizada

- **Sintaxis PHP:** `php -l` sobre todos los archivos de `config/`, `src/`, `templates/` y `lang/` → **0 errores**.
- **Paridad de diccionarios:** landing 204×5; legal 71×5; app es 450 / ca 450 / en,eu,gl 335 con 115 fallback.
- **Playwright — flujo legal y panel (`verify.js`):** 0 fallos.
  - Páginas legales públicas en `es`, `ca`, `en`, `eu`, `gl` con `lang`, título, aviso pendiente, pestañas e índice correctos.
  - Selector de idioma, enlaces del pie, redirección `/legal` → `/legal/aviso`.
  - Acceso de invitado y de usuario logueado; botón «Volver al panel».
  - Sidebar con sección legal; `/login` redirige a `/dashboard` con sesión.
  - Dropdown de acciones rápidas por teclado.
  - Calendario accesible por teclado.
  - Guardado real de datos del titular desde **Administración > Organización**, renderizado en `/legal/aviso` y restauración a pendiente al vaciarlos (base de datos dejada en estado pendiente).
  - Cero errores de consola, página o violaciones CSP.
- **Playwright — vistas y comportamientos (`verify2.js`):** 0 fallos.
  - 20+ vistas del panel renderizan sin errores fatales/avisos ni violaciones CSP/consola (jobs, calendar, platforms, chat, cv, cv/view, privacy, appointments/create, history, admin/options, admin/organization, trainings, self-applications, appointments, sponsors, backups, notifications, ai/review, counselor/candidates, help).
  - `data-confirm`, `data-toggle-pwd`, `data-print`, `data-autosubmit`, `data-nav-base` y toggle de pizarra en Meet con `aria-pressed`.
  - Iframes de Meet con `title` y sin violaciones CSP.
- **Accesibilidad (`audit_a11y.js`):** 17/17 vistas OK.
- **Sesión caducada:** redirección 302 a login y flash traducido mostrado.
- **Cabeceras:** comprobadas por HTTP; `Permissions-Policy` con cámara/micro limitadas a `self` y `meet.jit.si`.
- **Docker Compose:** `docker compose config --quiet` válido.

---

## 8. Limitaciones y recomendaciones

1. **Datos legales pendientes:** configurar razón social, NIF/CIF, domicilio, email de contacto/privacidad y DPO antes de publicar. Los textos legales son una base técnica y deben ser revisados por asesoría jurídica/DPO.
2. **Traducciones de la app:** 115 claves de la aplicación en `en`, `eu` y `gl` siguen usando respaldo en español. La landing y las páginas legales sí están completas en los cinco idiomas.
3. **CSP `style-src 'unsafe-inline'`:** se mantiene por la gran cantidad de atributos `style="..."` heredados. Endurecerlo exigiría migrar esos estilos a hojas o clases.
4. **Servicios de terceros:** Jitsi Meet, WBO, YouTube y OpenStreetMap/Nominatim son iframes o peticiones externas cuando el usuario los usa; su disponibilidad, cookies y accesibilidad quedan fuera del control propio.
5. **Emojis heredados y vista CV imprimible:** los emojis decorativos se sustituyeron en las pantallas actualizadas, pero pueden quedar restos en plantillas heredadas no incluidas en esta iteración. `templates/cv/view.php` mantiene `lang="es"` y rótulos en español.
6. **Auditoría manual pendiente:** se recomienda una revisión final con lector de pantalla (NVDA/VoiceOver), zoom 200/400 % y pruebas con usuarios reales antes de producción.

---

## 9. Configuración

### Administración
**Administración > Organización**:
- Nombre, colores, logo y favicon de la organización.
- Datos legales del titular: razón social, NIF/CIF, domicilio social, correo de contacto/privacidad y correo del DPO.

### Variables de entorno (`.env.docker` / `compose.yaml`)
| Variable | Uso | Valor por defecto |
|---|---|---|
| `TAULER_SESSION_IDLE_TIMEOUT` | Caducidad por inactividad (s) | `1800` |
| `TAULER_SESSION_ABSOLUTE_TIMEOUT` | Duración máxima de sesión (s) | `28800` |
| `TAULER_LEGAL_HOLDER_NAME` | Razón social / titular | vacío |
| `TAULER_LEGAL_HOLDER_NIF` | NIF / CIF | vacío |
| `TAULER_LEGAL_HOLDER_ADDRESS` | Domicilio social | vacío |
| `TAULER_LEGAL_HOLDER_EMAIL` | Correo de contacto / privacidad | vacío |
| `TAULER_LEGAL_DPO_EMAIL` | Correo del DPO | vacío |

Las variables de entorno se pasan al contenedor como `SESSION_*` y `LEGAL_*`; los datos guardados en Administración tienen prioridad.

---

## 10. Archivos principales

**Nuevos**
- `lang/legal_es.php`, `lang/legal_ca.php`, `lang/legal_en.php`, `lang/legal_eu.php`, `lang/legal_gl.php`
- `templates/legal/index.php`
- `templates/partials/icons.php`
- `public/assets/vendor/leaflet/1.9.4/*`
- `AUDITORIA.md`

**Modificados**
- `src/I18n.php`, `src/Router.php`, `src/CvService.php`, `src/TaskNoteService.php`, `src/Organization.php`
- `config/app.php`
- `templates/login.php`, `templates/legal/index.php`, `templates/partials/header.php`, `templates/partials/footer.php`
- `templates/dashboard.php`, `templates/chat/index.php`, `templates/appointments/form.php`, `templates/admin/organization.php`, `templates/cv/index.php`, `templates/cv/view.php`
- Plantillas de agenda, calendario, plataformas, historial, detalle, formaciones, autocandidaturas, candidaturas, patrocinadores, Meet y admin de opciones
- `lang/{es,ca,en,eu,gl}.php` y `lang/{es,ca,en,eu,gl}_extra.php`
- `compose.yaml`, `.env.docker.example`
