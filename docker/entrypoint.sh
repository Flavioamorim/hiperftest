#!/bin/sh

echo ""
echo "========================================="
echo "  HyperF Users API - Iniciando..."
echo "========================================="
echo ""

# ---- 1. Composer Install ----
echo "[1/4] Verificando dependencias do Composer..."
cd /var/www && composer install --no-interaction --prefer-dist
echo "[1/4] Dependencias OK!"

# ---- 2. Aguardar MySQL ----
echo "[2/4] Aguardando MySQL em $DB_HOST:$DB_PORT ..."
RETRIES=30
COUNT=0
until php -r "
    \$dsn = 'mysql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT') . ';dbname=' . getenv('DB_DATABASE');
    try {
        new PDO(\$dsn, getenv('DB_USERNAME'), getenv('DB_PASSWORD'), [PDO::ATTR_TIMEOUT => 2]);
        exit(0);
    } catch (Exception \$e) {
        exit(1);
    }
" 2>/dev/null; do
    COUNT=$((COUNT + 1))
    if [ "$COUNT" -ge "$RETRIES" ]; then
        echo "ERRO: MySQL nao ficou disponivel apos $RETRIES tentativas."
        exit 1
    fi
    echo "    MySQL ainda nao pronto... tentativa $COUNT/$RETRIES. Aguardando 3s..."
    sleep 3
done
echo "[2/4] MySQL disponivel!"

# ---- 3. Limpar cache e rodar migrations ----
echo "[3/4] Limpando cache de container..."
rm -rf /var/www/runtime/container

echo "[3/4] Rodando migrations..."
cd /var/www && php bin/hyperf.php migrate --force
echo "[3/4] Migrations concluidas!"

# ---- 4. Iniciar servidor ----
echo ""
echo "========================================="
echo "  Servidor HyperF rodando em:"
echo "  http://localhost:9501"
echo ""
echo "  Apos alterar codigo, recarregue com:"
echo "  docker-compose restart app"
echo "========================================="
echo ""

exec php /var/www/bin/hyperf.php start
