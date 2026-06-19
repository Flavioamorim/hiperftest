FROM hyperf/hyperf:8.1-alpine-v3.16-swoole-slim

LABEL maintainer="Flavio Amorim <flavinho177@gmail.com>"

ARG timezone=America/Sao_Paulo

ENV TIMEZONE=${timezone} \
    APP_ENV=dev \
    SCAN_CACHEABLE=(false)

RUN set -ex \
    && apk update \
    && apk add --no-cache tzdata dos2unix \
    && ln -sf /usr/share/zoneinfo/${TIMEZONE} /etc/localtime \
    && echo "${TIMEZONE}" > /etc/timezone \
    && rm -rf /var/cache/apk/*

WORKDIR /var/www

COPY . .

# Converte CRLF -> LF (necessário no Windows) e garante permissão de execução
RUN dos2unix /var/www/docker/entrypoint.sh && chmod +x /var/www/docker/entrypoint.sh

EXPOSE 9501

# Usa "sh" explicitamente para evitar problema de permissão com volume montado no Windows
ENTRYPOINT ["sh", "/var/www/docker/entrypoint.sh"]
