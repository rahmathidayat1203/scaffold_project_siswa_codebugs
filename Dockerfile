FROM php:8.4-fpm-bookworm

ARG UID=1000
ARG GID=1000

# Paket sistem dasar, Node.js 22 LTS (untuk Vite & Bootstrap 5), dan ekstensi PHP Laravel
RUN apt-get update && apt-get install -y --no-install-recommends \
        ca-certificates \
        curl \
        git \
        gnupg \
        libzip-dev \
        unzip \
    && mkdir -p /etc/apt/keyrings \
    && curl -fsSL https://deb.nodesource.com/gpgkey/nodesource-repo.gpg.key | gpg --dearmor -o /etc/apt/keyrings/nodesource.gpg \
    && echo "deb [signed-by=/etc/apt/keyrings/nodesource.gpg] https://deb.nodesource.com/node_22.x nodistro main" > /etc/apt/sources.list.d/nodesource.list \
    && apt-get update && apt-get install -y --no-install-recommends nodejs \
    && docker-php-ext-install \
        bcmath \
        pcntl \
        pdo_mysql \
        zip \
    && groupmod -o -g ${GID} www-data \
    && usermod -o -u ${UID} -g www-data -d /home/www-data -m www-data \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Salin binary Composer resmi & script auto-setup (strip CRLF agar aman di Windows Docker Desktop)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY docker/entrypoint.sh /usr/local/bin/codebugs-entrypoint
RUN sed -i 's/\r$//' /usr/local/bin/codebugs-entrypoint \
    && chmod +x /usr/local/bin/codebugs-entrypoint \
    && mkdir -p /home/www-data /var/www/html/node_modules \
    && chown -R www-data:www-data /home/www-data /var/www/html

WORKDIR /var/www/html

USER www-data

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/codebugs-entrypoint"]
CMD ["php-fpm"]
