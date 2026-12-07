# AMpratas — WordPress + WooCommerce (paralelo)

Prova de conceito em paralelo ao projeto Laravel/Filament (`../AMpratas`).

| Projeto | Stack | Porta |
|---------|-------|-------|
| `AMpratas` | Laravel + Filament | http://localhost:8090 |
| `AMpratas-wp` | WordPress + WooCommerce | http://localhost:8091 |

## Subir

```bash
cd ~/Documents/AMpratas-wp
cp -n .env.example .env   # se ainda não tiver .env
docker compose up -d
# o container wpcli roda o bootstrap (tema, WooCommerce, etc.)
docker compose logs -f wpcli
# fotos dos produtos (biblioteca de mídia)
sh scripts/restore-uploads.sh
```

Na **primeira** subida o MySQL importa sozinho `docker/ampratas_wp.sql`.  
Se o volume `db_data` já existir e você quiser forçar o dump de novo:

```bash
docker compose down -v
docker compose up -d
sh scripts/restore-uploads.sh
```

## Acessos

- **Loja:** http://localhost:8091
- **Admin WP:** http://localhost:8091/wp-admin
  - user: `admin`
  - senha: `ampratas123`
- **MySQL:** `127.0.0.1:3312` (`ampratas` / `ampratas`)

## Arquivos para enviar a outra máquina

| Arquivo | O que é |
|---------|---------|
| `docker/ampratas_wp.sql` | Dump do banco (8 produtos, categorias, configs) |
| `docker/uploads.tar.gz` | Fotos da biblioteca de mídia do WooCommerce |

Envie a pasta do projeto **sem** o `.env` (use `.env.example`). As URLs do dump apontam para `http://localhost:8091`.

## Pagamento

O checkout já tem o gateway **AMpratas — Pagamentos** (WooCommerce → Pagamentos).

- **Demonstração** (padrão): o pedido é gravado como aguardando e nada é cobrado.
- **Produção:** informe a URL do POST, a chave secreta e o segredo do webhook. O formato do JSON e a leitura da resposta ficam em `wp-content/themes/ampratas/inc/gateway/class-ampratas-payment-client.php`.
- Webhook: `POST /wp-json/ampratas/v1/payments/webhook` com header `X-AMPratas-Signature` (HMAC-SHA256 do corpo).

## O que vem pronto

- Tema `ampratas` (visual alinhado à marca)
- WooCommerce ativado
- Categorias (Alianças, Anéis, Colares…)
- Produtos demo com fotos da marca

## Comparar com o Laravel

- Laravel (`8090`): admin Filament custom + arquitetura limpa + MinIO
- WordPress (`8091`): admin nativo Woo + plugins de pagamento/frete prontos

Os dois rodam ao mesmo tempo para você decidir o caminho.
