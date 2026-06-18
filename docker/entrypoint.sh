#!/bin/sh
set -e

echo "==> Verificando dependências do Composer..."
if [ ! -d "/var/www/vendor" ]; then
    echo "==> Rodando composer install..."
    cd /var/www && composer install --no-interaction --prefer-dist --optimize-autoloader
else
    echo "==> Vendor já existe, pulando composer install."
fi

echo "==> Aguardando MySQL ficar disponível..."
until php -r "
    try {
        \$pdo = new PDO(
            'mysql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT') . ';dbname=' . getenv('DB_DATABASE'),
            getenv('DB_USERNAME'),
            getenv('DB_PASSWORD')
        );
        echo 'OK';
    } catch (Exception \$e) {
        exit(1);
    }
" 2>/dev/null; do
    echo "==> MySQL ainda não está pronto. Aguardando 3 segundos..."
    sleep 3
done

echo "==> MySQL disponível!"

echo "==> Limpando cache de container..."
rm -rf /var/www/runtime/container

echo "==> Rodando migrations..."
cd /var/www && php bin/hyperf.php migrate --force 2>/dev/null || echo "==> Migrations finalizadas (ou já aplicadas)."

echo "==> Iniciando servidor HyperF na porta 9501..."
exec php /var/www/bin/hyperf.php start
