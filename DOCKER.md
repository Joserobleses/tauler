# Tauler en Docker (PHP 8.5 + MariaDB)

Entorno de desarrollo autocontenido para el proyecto **tauler2**: PHP 8.5 con Apache,
MariaDB 11.4 (o MySQL 8.4 alternativo) y phpMyAdmin opcional. No necesita XAMPP,
Composer ni PHP instalados en el equipo; solo Docker.

## Arranque rápido

```powershell
docker compose up -d --build
```

- Aplicación: <http://localhost:8090> (la landing está en `/login`)
- Estado de los contenedores: `docker compose ps`
- Logs de PHP/Apache: `docker compose logs -f app`

La primera vez se construye la imagen `tauler2-app:latest` (a partir de
`php:8.5-apache`) y MariaDB importa automáticamente `docker/db/01-taulerempleu.sql`
(32 tablas y datos de ejemplo). Las siguientes veces los datos se conservan en el
volumen `tauler2_mariadb_data`.

## Usuarios de ejemplo

El volcado incluye tres usuarios de prueba (contraseña `password` para los tres):

| Rol         | Email                    | Contraseña |
|-------------|--------------------------|------------|
| Superadmin  | `admin@tauler.local`     | `password` |
| Orientador  | `orientador@tauler.local`| `password` |
| Candidato   | `candidato@tauler.local` | `password` |

## Qué se crea

| Servicio     | Imagen / build         | Puerto host | Notas                                                        |
|--------------|------------------------|-------------|--------------------------------------------------------------|
| `app`        | `tauler2-app:latest`   | 8090 → 80   | Código montado en vivo (`.:/var/www/html`); `storage` en volumen |
| `db`         | `mariadb:11.4`         | 3309 → 3306 | Volumen `tauler2_mariadb_data`; init en `docker/db/`          |
| `phpmyadmin` | `phpmyadmin:latest`    | 8091 → 80   | Solo con `--profile tools`                                    |
| `mysql`      | `mysql:8.4`            | 3310 → 3306 | Solo con `--profile mysql` (alternativa a MariaDB)            |

Volúmenes: `tauler2_mariadb_data` (base de datos), `tauler2_mysql_data` (solo perfil
mysql) y `tauler2_tauler_storage` (adjuntos privados y copias).

## Configuración opcional

Copia `.env.docker.example` a `.env.docker`, ajusta lo que necesites y arranca con:

```powershell
docker compose --env-file .env.docker up -d --build
```

Sin ese archivo se usan los valores por defecto del `compose.yaml`. Variables
principales:

| Variable                 | Por defecto        | Uso                                              |
|--------------------------|--------------------|--------------------------------------------------|
| `TAULER_PORT`            | `8090`             | Puerto HTTP en el host                           |
| `TAULER_DB_PORT_HOST`    | `3309`             | Puerto de MariaDB en el host                     |
| `TAULER_PHP_VERSION`     | `8.5`              | Versión de la imagen `php:<versión>-apache`      |
| `TAULER_DB_NAME`         | `taulerempleu`     | Nombre de la base de datos                       |
| `TAULER_DB_USER`         | `tauler`           | Usuario de la aplicación                         |
| `TAULER_DB_PASSWORD`     | `tauler_dev_pass`  | Contraseña de la aplicación                      |
| `TAULER_DB_ROOT_PASSWORD`| `tauler_root_pass` | Contraseña de root en MariaDB/MySQL              |
| `TAULER_APP_KEY`         | clave de ejemplo   | Clave de `CryptoService` (cámbiala en producción)|
| `TAULER_AI_PROVIDER`     | `local`            | `local` (motor de reglas) u `openai`             |
| `TAULER_AI_API_KEY`      | vacío              | Clave de OpenAI si usas ese proveedor            |
| `TAULER_PMA_PORT`        | `8091`             | Puerto de phpMyAdmin (perfil `tools`)            |

> Las variables se inyectan en el contenedor como `DB_HOST`, `DB_PORT`,
> `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `APP_KEY`, `AI_PROVIDER`,
> `AI_API_KEY` y `AI_MODEL`. `config/app.php` da prioridad a las variables de
> entorno reales sobre el archivo `.env`, por lo que no hace falta crear un `.env`
> para usar Docker (y un `.env` pensado para ejecución nativa no interfiere).

## Base de datos

- **Importación automática**: solo ocurre cuando el volumen de datos está vacío.
  Si cambias el SQL de `docker/db/` o quieres empezar de cero:
  ```powershell
  docker compose down -v
  docker compose up -d --build
  ```
  (`down -v` borra también los adjuntos del volumen `tauler_storage`).
- **Importar otro volcado** (sustituye `taulerempleu` por tu base si cambia):
  ```powershell
  cmd /c "docker compose exec -T db mariadb -uroot -ptauler_root_pass taulerempleu < mi_volcado.sql"
  ```
  En bash/WSL: `docker compose exec -T db mariadb -uroot -ptauler_root_pass taulerempleu < mi_volcado.sql`
- **Exportar**:
  ```powershell
  cmd /c "docker compose exec -T db mariadb-dump -uroot -ptauler_root_pass taulerempleu > backup.sql"
  ```
- **Migración de la app** (`storage/migrate.php`):
  ```powershell
  docker compose exec app php storage/migrate.php
  ```
- **phpMyAdmin** (opcional):
  ```powershell
  docker compose --profile tools up -d
  ```
  <http://localhost:8091> — usuario `tauler` / `tauler_dev_pass` (o `root` /
  `tauler_root_pass`).

## MySQL 8.4 en lugar de MariaDB

El perfil `mysql` está probado y también importa el volcado sin cambios:

```powershell
Copy-Item .env.docker.example .env.docker
# edita .env.docker y pon: TAULER_DB_HOST=mysql
docker compose --env-file .env.docker --profile mysql up -d --build
```

Nota: `app` depende de `db` (MariaDB) en el compose, así que ese perfil arranca
también MariaDB; si solo quieres MySQL puedes pararlo después con
`docker compose stop db`.

## Comandos útiles

```powershell
docker compose ps                      # estado
docker compose logs -f app             # logs de Apache/PHP
docker compose exec app php -v         # versión de PHP
docker compose exec app php -m         # extensiones cargadas
docker compose exec app bash           # shell dentro del contenedor
docker compose restart app             # reiniciar solo la app
docker compose down                    # parar (conserva volúmenes y datos)
docker compose down -v                 # parar y borrar también los datos
docker compose build --no-cache app    # reconstruir la imagen desde cero
```

Para cambiar de versión de PHP edita `TAULER_PHP_VERSION` en `.env.docker` y
ejecuta `docker compose --env-file .env.docker up -d --build`.

## Estructura de los archivos Docker

```
Dockerfile                 imagen PHP 8.5 + Apache + pdo_mysql (mbstring/curl ya en la base)
compose.yaml               app + MariaDB + perfiles mysql y tools (phpMyAdmin)
.dockerignore              excluye .env, volcados y datos de storage de la imagen
.env.docker.example        plantilla de configuración opcional
docker/
  apache-vhost.conf        DocumentRoot en /public, FallbackResource /index.php, bloqueo de carpetas internas
  php.ini                  límites de subida 48M/64M (adjuntos de hasta 40 MB), sesiones, opcache
  db/01-taulerempleu.sql   volcado inicial (estructura + datos de ejemplo)
DOCKER.md                  esta documentación
```

## Notas

- El código se monta en vivo: los cambios en PHP, CSS o plantillas se ven al
  recargar (OPcache con `validate_timestamps=1`). Solo hay que reconstruir si
  cambian el `Dockerfile`, `docker/php.ini` o `docker/apache-vhost.conf`.
- `storage/` vive en un volumen con permisos de `www-data`; los adjuntos subidos
  y las copias quedan ahí y no en la carpeta del proyecto.
- El volcado `docker/db/01-taulerempleu.sql` contiene datos de ejemplo (usuarios
  con contraseñas de prueba). No lo subas a un repositorio público.
- El perfil `tools` y el perfil `mysql` no se levantan por defecto.
