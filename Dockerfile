FROM hyperf/hyperf:8.1-alpine-v3.16-swoole-slim

LABEL maintainer="Flavio Amorim <flavinho177@gmail.com>"

ARG timezone=America/Sao_Paulo

ENV TIMEZONE=${timezone} \
    APP_ENV=dev \
    SCAN_CACHEABLE=(false)

RUN set -ex \
    && apk update \
    && apk add --no-cache tzdata \
    && ln -sf /usr/share/zoneinfo/${TIMEZONE} /etc/localtime \
    && echo "${TIMEZONE}" > /etc/timezone \
    && rm -rf /var/cache/apk/*

WORKDIR /var/www

COPY . .

RUN chmod +x /var/www/docker/entrypoint.sh

EXPOSE 9501

ENTRYPOINT ["/var/www/docker/entrypoint.sh"]
