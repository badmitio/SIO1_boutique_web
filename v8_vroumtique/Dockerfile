FROM dunglas/frankenphp

RUN install-php-extensions pdo pdo_mysql mbstring

COPY Caddyfile /etc/frankenphp/Caddyfile
COPY . /app

EXPOSE 80