# Tauler · Orientación laboral

**Tauler** es una plataforma web para equipos de orientación laboral que reúne en un único panel candidaturas, formaciones, autocandidaturas, agenda, conversaciones, videollamadas y seguimiento. Diseñada con privacidad desde el diseño (RGPD/LOPDGDD), soporte para IA ética con supervisión humana (EU AI Act) y accesibilidad como parte del producto.

![Portada de Tauler](docs/screenshots/portada.jpg)

## Capturas

### Plataforma
![Vista general de la plataforma](docs/screenshots/plataforma.jpg)

### Copiloto de IA ético
![Copiloto de IA ético](docs/screenshots/copiloto-etico.jpg)

### Acceso al panel
![Acceso al panel](docs/screenshots/acceso.jpg)

## Funcionalidades principales

- **Landing y acceso** con estética editorial-tech, traducidos al español, catalán, euskera, gallego e inglés.
- **Panel de orientación** con métricas, agenda del día y accesos rápidos.
- **Candidaturas, formaciones y autocandidaturas**: listados con búsqueda, filtros, estados, ficha de detalle, contacto, pasos del proceso y adjuntos privados.
- **Agenda y calendario**: citas presenciales o virtuales, geolocalización con mapa, recordatorios y vista mensual accesible por teclado.
- **Videollamadas y pizarra colaborativa**: integración con Jitsi Meet y WBO en salas por cita o conversación.
- **CV Digital de 1 página**: editor de perfil, experiencia, formación, competencias e idiomas, con vista imprimible/PDF.
- **Copiloto de IA ético**: borradores y sugerencias con anonimización previa, revisión humana obligatoria, registro de auditoría y proveedor local por defecto.
- **Chat y mensajería interna**, notificaciones y registro de acciones.
- **Plataformas de empleo, patrocinadores, copias de seguridad e importación/exportación JSON**.
- **Privacidad y RGPD**: exportación de datos, gestión de consentimiento y solicitud de borrado.
- **Páginas legales públicas configurables**: aviso legal, política de privacidad, política de cookies y declaración de accesibilidad.
- **Seguridad y accesibilidad**: CSP con nonces, sesiones con caducidad, CSRF, consultas preparadas, contraste AA, navegación por teclado y estilos de impresión.

## Ficha de detalle e histórico

Cada candidatura, formación y autocandidatura incluye una **ficha de detalle** accesible desde el listado, con cuatro bloques:

1. **Datos del registro** (todos los campos).
2. **Datos de contacto** de la persona de RRHH o del centro formativo.
3. **Pasos del proceso** (línea temporal con fecha y descripción).
4. **Documentos adjuntos** (CV, cartas, justificantes, capturas, etc.).

### Adjuntos

- Formatos admitidos: `.docx`, `.odt`, `.pdf`, `.jpg`, `.jpeg`, `.bmp`.
- Límite: **40 MB** por archivo.
- Almacenamiento privado (no accesible por URL directa).
- Validación MIME real, no sólo por extensión.
- Descarga sólo para usuarios autorizados.
- Hash SHA-256 guardado para verificar la integridad.

## Tecnologías

- **PHP 8.2+** (Docker usa PHP 8.5) con PDO y `ATTR_EMULATE_PREPARES => false`.
- **Apache** con reglas de reescritura y cabeceras de seguridad.
- **MariaDB 11.4** (también compatible con MySQL 8.4 mediante perfil Docker).
- **HTML, CSS y JavaScript** propios, sin framework de frontend.
- **Leaflet 1.9.4** y fuentes `Inter Tight` / `JetBrains Mono` autoalojadas.
- **Docker Compose** para un entorno de desarrollo autocontenido.

## Arranque rápido con Docker

Requisitos: Docker Desktop o Docker Engine con el plugin `docker compose`.

```powershell
git clone https://github.com/Joserobleses/tauler.git
cd tauler
docker compose up -d --build
```

- Aplicación: <http://localhost:8090> (la landing está en `/login`).
- Páginas legales: <http://localhost:8090/legal/aviso>, `/legal/privacidad`, `/legal/cookies`, `/legal/accesibilidad`.
- Comprobar contenedores: `docker compose ps`.
- Logs: `docker compose logs -f app`.

La primera vez, MariaDB importa automáticamente `docker/db/01-taulerempleu.sql` con la estructura y datos de ejemplo. Las siguientes veces los datos se conservan en el volumen `tauler2_mariadb_data`.

### Usuarios de ejemplo

Contraseña para los tres: `password`.

| Rol | Email |
|---|---|
| Superadmin | `admin@tauler.local` |
| Orientador | `orientador@tauler.local` |
| Candidato | `candidato@tauler.local` |

> Los usuarios y credenciales anteriores son sólo para el entorno de demostración. Cámbialos antes de usar la aplicación en producción.

## Configuración

Copia `.env.docker.example` a `.env.docker`, ajusta los valores necesarios y arranca con:

```powershell
docker compose --env-file .env.docker up -d --build
```

Variables principales:

| Variable | Por defecto | Uso |
|---|---|---|
| `TAULER_PORT` | `8090` | Puerto HTTP en el host |
| `TAULER_DB_PORT_HOST` | `3309` | Puerto de MariaDB en el host |
| `TAULER_PHP_VERSION` | `8.5` | Versión de la imagen `php:<versión>-apache` |
| `TAULER_DB_NAME` | `taulerempleu` | Nombre de la base de datos |
| `TAULER_DB_USER` | `tauler` | Usuario de la aplicación |
| `TAULER_DB_PASSWORD` | `tauler_dev_pass` | Contraseña de la aplicación |
| `TAULER_DB_ROOT_PASSWORD` | `tauler_root_pass` | Contraseña de root en MariaDB/MySQL |
| `TAULER_APP_KEY` | clave de ejemplo | Clave de `CryptoService` (cámbiala en producción) |
| `TAULER_AI_PROVIDER` | `local` | `local` (motor de reglas) u `openai` |
| `TAULER_AI_API_KEY` | vacío | Clave de OpenAI si usas ese proveedor |
| `TAULER_SESSION_IDLE_TIMEOUT` | `1800` | Caducidad de sesión por inactividad (segundos) |
| `TAULER_SESSION_ABSOLUTE_TIMEOUT` | `28800` | Duración máxima absoluta de la sesión (segundos) |
| `TAULER_LEGAL_HOLDER_NAME` | vacío | Razón social o nombre del titular |
| `TAULER_LEGAL_HOLDER_NIF` | vacío | NIF / CIF del titular |
| `TAULER_LEGAL_HOLDER_ADDRESS` | vacío | Domicilio social |
| `TAULER_LEGAL_HOLDER_EMAIL` | vacío | Correo de contacto / privacidad |
| `TAULER_LEGAL_DPO_EMAIL` | vacío | Correo del delegado de protección de datos (DPO) |

También se puede activar phpMyAdmin (`docker compose --profile tools up -d`, puerto `8091`) o MySQL 8.4 (`docker compose --profile mysql up -d`). Toda la información de Docker está en [DOCKER.md](DOCKER.md).

## Páginas legales y datos del titular

Las páginas legales son públicas y accesibles sin iniciar sesión:

- `/legal/aviso` — Aviso legal (LSSI-CE).
- `/legal/privacidad` — Política de privacidad (RGPD, LOPDGDD, EU AI Act).
- `/legal/cookies` — Política de cookies.
- `/legal/accesibilidad` — Declaración de accesibilidad (WCAG 2.1 AA, UNE-EN 301549, Llei 13/2014 i Decret 56/2009).

Los datos identificativos del titular se configuran en **Administración > Organización** o mediante las variables `TAULER_LEGAL_*`. Mientras no se configuren, las páginas muestran un aviso y marcadores `[pendiente de configurar]` traducidos, sin inventar datos.

> Los textos legales incluidos son una base técnica y deben ser revisados por asesoría jurídica y por el DPO antes de publicarlos.

## Seguridad y accesibilidad

- **CSP** con nonces para scripts, `script-src-attr 'none'` y sin manejadores inline `on*`.
- **Sesiones** con cookies `HttpOnly`, `SameSite=Lax`, `Secure` bajo HTTPS, caducidad por inactividad y máxima absoluta.
- **CSRF** en formularios POST, escapado de salida y consultas preparadas nativas.
- **Permisos del navegador** acotados a geolocalización propia, cámara y micrófono para Jitsi Meet.
- **Accesibilidad AA**: enlaces de salto, landmarks, foco visible, navegación por teclado en menús y calendario, estados ARIA, etiquetas de formulario, `prefers-reduced-motion` y estilos de impresión.
- **Internacionalización**: landing y páginas legales completas en `es`, `ca`, `eu`, `gl` y `en`; panel en español y catalán completos, con respaldo al español para las claves pendientes en euskera, gallego e inglés.

El detalle de la auditoría, las verificaciones realizadas y las limitaciones conocidas está en [AUDITORIA.md](AUDITORIA.md).

## Estructura del proyecto

```text
config/         Configuración, sesión, CSP y helpers globales
docker/         Configuración de Apache, PHP y volcado inicial de base de datos
lang/           Diccionarios de la app, landing y páginas legales (5 idiomas)
public/         Documento raíz, assets, fuentes y Leaflet autoalojado
src/            Servicios y lógica de aplicación (Router, Auth, I18n, etc.)
storage/        Scripts de mantenimiento y almacenamiento privado (no versionado)
templates/      Vistas PHP: panel, landing, legal, parciales y helpers de iconos
docs/           Capturas para la documentación
```

## Documentación

- [DOCKER.md](DOCKER.md) — entorno Docker, variables, perfiles y volúmenes.
- [AUDITORIA.md](AUDITORIA.md) — auditoría técnica, cambios aplicados y resultados de verificación.
- [CONTEXT.md](CONTEXT.md) — contexto y evolución del proyecto.
- [.env.docker.example](.env.docker.example) — plantilla de variables de entorno.

---

Repositorio: <https://github.com/Joserobleses/tauler>
