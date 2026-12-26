FROM php:8.2-cli-bookworm
RUN apt-get update && apt-get install -y --no-install-recommends ca-certificates libpq-dev libonig-dev libsqlite3-dev \
    && docker-php-ext-install pdo_pgsql pdo_sqlite mbstring \
    && rm -rf /var/lib/apt/lists/*
WORKDIR /app
COPY . /app
ENV FORCE_HTTPS=1
CMD ["sh", "-c", "exec php -S 0.0.0.0:${PORT:-10000} router.php"]
