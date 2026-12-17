#!/bin/sh
# Ajustes de produção no WordPress já instalado (rodar via wp-cli / container).
# Uso: docker compose run --rm --entrypoint sh wpcli /scripts/harden-production.sh
set -e

echo "[AMpratas] Endurecendo instalação para produção..."

if ! wp core is-installed --allow-root 2>/dev/null; then
  echo "WordPress ainda não está instalado. Abortando."
  exit 1
fi

# Gateway demo AMpratas desligado; Mercado Pago oficial permanece como estiver.
wp option patch update woocommerce_ampratas_settings enabled no --allow-root 2>/dev/null \
  || wp eval 'update_option("woocommerce_ampratas_settings", array_merge((array) get_option("woocommerce_ampratas_settings", []), ["enabled" => "no"]));' --allow-root

# Sem comprador/vendedor de teste.
wp option delete _test_user_v1 --allow-root 2>/dev/null || true

# Domínio público: se WP_HOME estiver no ambiente, alinhar opções do site.
if [ -n "$WP_HOME" ]; then
  wp option update home "$WP_HOME" --allow-root
  wp option update siteurl "${WP_SITEURL:-$WP_HOME}" --allow-root
  echo "home/siteurl => $WP_HOME"
fi

# Domínio customizado do Mercado Pago = mesmo host público (sem ngrok).
if [ -n "$WP_HOME" ]; then
  case "$WP_HOME" in
    *ngrok*|*trycloudflare*)
      echo "AVISO: WP_HOME ainda parece túnel de teste. Ajuste antes do go-live."
      ;;
    https://*)
      wp option update _mp_custom_domain "$WP_HOME" --allow-root
      wp option update _mp_custom_domain_options yes --allow-root
      echo "_mp_custom_domain => $WP_HOME"
      ;;
  esac
fi

echo "[AMpratas] Pronto. Ainda falta no painel:"
echo "  - Credenciais reais do Mercado Pago"
echo "  - SMTP real (MAIL_*)"
echo "  - Senha do admin"
echo "  - Preços dos produtos"
echo "  - Pedido de validação (valor baixo)"
