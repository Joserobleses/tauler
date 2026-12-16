# Imagen de desarrollo para Tauler (PHP + Apache)
# La versión de PHP se puede cambiar sin tocar el archivo:
#   TAULER_PHP_VERSION=8.5 (en .env.docker) y docker compose up -d --build
ARG PHP_VERSION=8.5
FROM php:${PHP_VERSION}-apache

# Extensiones que necesita la aplicación:
#  - pdo_mysql : acceso a MariaDB/MySQL
#  - mbstring  : mb_strlen(), mb_substr(), mb_strtolower()...
#  - curl      : proveedor OpenAI opcional de AIService
# La imagen oficial de PHP ya trae las librerías de compilación necesarias.
# En PHP 8.5 mbstring/curl ya vienen compiladas, por eso se comprueban antes
# de instalar para no duplicarlas (opcache siempre viene en la imagen oficial).
RUN docker-php-ext-install pdo_mysql \
    && for ext in mbstring curl; do \
         php -m | grep -qi "^${ext}$" || docker-php-ext-install "${ext}"; \
       done \
    && a2enmod rewrite headers

# Configuración propia del proyecto
COPY docker/php.ini /usr/local/etc/php/conf.d/tauler.ini
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf

# Endurecimiento básico del servidor
RUN printf "ServerTokens Prod\nServerSignature Off\n" > /etc/apache2/conf-available/security-hardening.conf \
    && a2enconf security-hardening

WORKDIR /var/www/html

# Código de la aplicación (en desarrollo se sustituye por un bind mount)
COPY . /var/www/html

# Directorios de escritura para adjuntos y copias de seguridad
RUN mkdir -p /var/www/html/storage/uploads/attachments /var/www/html/storage/backups \
    && chown -R www-data:www-data /var/www/html/storage \
    && chmod -R 775 /var/www/html/storage

EXPOSE 80
