FROM dunglas/frankenphp

RUN install-php-extensions pdo pdo_mysql mbstring

COPY . /app/public

ENV SERVER_NAME=":80"

EXPOSE 80