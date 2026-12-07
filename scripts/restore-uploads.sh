#!/bin/sh
# Restaura as fotos da biblioteca de mídia (produtos) no container WordPress.
# Use depois do primeiro `docker compose up -d`, quando a loja já estiver no ar.
set -e

ROOT="$(CDPATH= cd -- "$(dirname "$0")/.." && pwd)"
ARCHIVE="$ROOT/docker/uploads.tar.gz"

if [ ! -f "$ARCHIVE" ]; then
  echo "Arquivo não encontrado: $ARCHIVE"
  exit 1
fi

echo "[AMpratas WP] Restaurando uploads em ampratas-wp..."
docker compose -f "$ROOT/docker-compose.yml" cp "$ARCHIVE" wordpress:/tmp/uploads.tar.gz
docker compose -f "$ROOT/docker-compose.yml" exec -T wordpress \
  sh -c 'cd /var/www/html/wp-content && tar -xzf /tmp/uploads.tar.gz && chown -R www-data:www-data uploads && rm -f /tmp/uploads.tar.gz'
echo "[AMpratas WP] Uploads restaurados."
