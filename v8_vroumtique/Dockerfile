FROM dunglas/frankenphp

RUN install-php-extensions pdo pdo_mysql mbstring

WORKDIR /app

COPY . .

ENV SERVER_NAME=":80"
ENV FRANKENPHP_CONFIG="worker ./index.php"

EXPOSE 80