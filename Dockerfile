FROM --platform=linux/amd64 php:8.3-apache

# Extension PostgreSQL yang dibutuhkan aplikasi.
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev \
    && docker-php-ext-install pgsql pdo_pgsql \
    && apt-get purge -y libpq-dev \
    && apt-get autoremove -y \
    && rm -rf /var/lib/apt/lists/*

COPY "Website CRUD Fase 4/" /var/www/html/

EXPOSE 80
