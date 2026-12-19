# Official PHP 8.6 + Apache; GMP is built via docker-php-ext-install (same role as php8.6-gmp on Debian).
FROM php:8.6-apache

# php-rand version (set at build time via --build-arg PHP_RAND_VERSION=v1.2.5)
ARG PHP_RAND_VERSION=dev
ENV PHP_RAND_VERSION=${PHP_RAND_VERSION}

# Entrypoint: print version on start, then run the main process
RUN printf '%s\n' '#!/bin/sh' 'echo "php-rand ${PHP_RAND_VERSION:-unknown}"' 'exec "$@"' > /usr/local/bin/docker-entrypoint.sh \
    && chmod +x /usr/local/bin/docker-entrypoint.sh

# Install system dependencies and common PHP extensions (adjust as needed).
# CLIs for handlers: shellcheck (lint), openssh-client (ssh-keygen); curl for HEALTHCHECK.
# PHP 8.6: OPcache is always built in and loaded; it is enabled via custom.ini below.
# Do not use docker-php-ext-install opcache (it fails).
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libzip-dev libicu-dev libonig-dev libpng-dev libjpeg-dev libfreetype6-dev libxml2-dev libgmp-dev libyaml-dev git unzip \
        curl \
        openssh-client \
        shellcheck \
        python3 \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j4 pdo pdo_mysql mysqli intl zip gd gmp mbstring \
    && a2enmod rewrite headers expires \
    && rm -rf /var/lib/apt/lists/*

# Native YAML extension, built from the PECL release (the PHP 8.6 image has no pecl command).
# 2.3.0 still uses zval_dtor(), an alias PHP 8.6 removed; drop the CPPFLAGS define once a newer
# release fixes it (https://github.com/php/pecl-file_formats-yaml/issues/111).
ARG YAML_EXT_VERSION=2.3.0
ARG YAML_EXT_SHA256=bc8404807a3a4dc896b310af21a7f8063aa238424ff77f27eb6ffa88b5874b8a
RUN curl -fsSL -o /tmp/yaml.tgz "https://pecl.php.net/get/yaml-${YAML_EXT_VERSION}.tgz" \
    && echo "${YAML_EXT_SHA256}  /tmp/yaml.tgz" | sha256sum -c - \
    && tar -xzf /tmp/yaml.tgz -C /tmp \
    && cd "/tmp/yaml-${YAML_EXT_VERSION}" \
    && phpize \
    && ./configure CPPFLAGS="-Dzval_dtor=zval_ptr_dtor_nogc" \
    && make -j4 \
    && make install \
    && docker-php-ext-enable yaml \
    && rm -rf /tmp/yaml*

# Set recommended PHP settings (tune as necessary)
RUN { \
        echo "memory_limit=256M"; \
        echo "upload_max_filesize=32M"; \
        echo "post_max_size=32M"; \
        echo "date.timezone=UTC"; \
        echo "opcache.enable=1"; \
        echo "opcache.validate_timestamps=1"; \
        echo "opcache.max_accelerated_files=20000"; \
    } > /usr/local/etc/php/conf.d/custom.ini

# Commit shown in the About modal (--build-arg PHP_RAND_COMMIT=<sha>). Kept below the
# install layers so a new commit does not invalidate their cache.
ARG PHP_RAND_COMMIT=
ENV PHP_RAND_COMMIT=${PHP_RAND_COMMIT}

COPY . /var/www/html
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
HEALTHCHECK --interval=30s --timeout=3s CMD curl -f http://localhost/ || exit 1

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
CMD ["apache2-foreground"]