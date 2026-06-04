FROM dunglas/frankenphp

RUN install-php-extensions pdo pdo_mysql mbstring

WORKDIR /app

COPY . .

ENV SERVER_NAME=":80"

EXPOSE 80