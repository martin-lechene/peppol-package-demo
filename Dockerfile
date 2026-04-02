# Build from the parent folder that contains both repos, e.g.
#   cd d:\www-projects
#   docker compose -f peppol-package-demo/docker-compose.yml build
FROM php:8.2-apache-bookworm

RUN apt-get update && apt-get install -y --no-install-recommends \
    git unzip libsqlite3-dev libzip-dev \
    && docker-php-ext-install pdo_sqlite zip \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY peppol-package-demo/docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

ENV COMPOSER_ALLOW_SUPERUSER=1

COPY peppol-package-laravel /package
COPY peppol-package-demo /var/www/app

WORKDIR /var/www/app

RUN php -r "\$j = json_decode(file_get_contents('composer.json'), true); \
    foreach (\$j['repositories'] ?? [] as &\$r) { \
        if ((\$r['type'] ?? '') === 'path') { \$r['url'] = '/package'; } \
    } \
    file_put_contents('composer.json', json_encode(\$j, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));"

RUN composer install --no-interaction --prefer-dist --no-progress --no-ansi

COPY peppol-package-demo/docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

EXPOSE 80

ENTRYPOINT ["/entrypoint.sh"]
CMD ["apache2-foreground"]
