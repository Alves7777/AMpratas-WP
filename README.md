# AMpratas — WordPress + WooCommerce (`develop`)

Branch de **desenvolvimento e teste**. A branch `main` é a configuração de produção.

| Projeto | Stack | Porta |
|---------|-------|-------|
| `AMpratas` | Laravel + Filament | http://localhost:8090 |
| `AMpratas-wp` | WordPress + WooCommerce | http://localhost:8091 |

## Subir (local)

```bash
cd ~/Documents/AMpratas-wp
git checkout develop
cp -n .env.example .env   # preencha MAIL_* e MERCADOPAGO_TEST_PAYER_EMAIL
docker compose up -d
docker compose logs -f wpcli
sh scripts/restore-uploads.sh
```

Na **primeira** subida o MySQL importa `docker/ampratas_wp.sql`.  
Para forçar o dump de novo: `docker compose down -v && docker compose up -d`.

## Acessos

- **Loja:** http://localhost:8091
- **Admin WP:** http://localhost:8091/wp-admin — `admin` / `ampratas123`
- **MySQL:** `127.0.0.1:3312` (`ampratas` / `ampratas`)

## Teste de pagamento (Mercado Pago)

Credenciais do vendedor de teste vêm do projeto Laravel (`../AMpratas/.env`) e são gravadas no plugin.

O que esta branch adiciona para o teste funcionar:

| Arquivo | Função |
|---------|--------|
| `inc/mercadopago-test.php` | Troca o e-mail do comprador pelo `MERCADOPAGO_TEST_PAYER_EMAIL` na preferência |
| `mu-plugins/ampratas-mercadopago-test-seller.php` | Marca `_test_user_v1` para o plugin **não** enviar `sponsor_id` |
| `mu-plugins/ampratas-public-url.php` | Reescreve URLs quando a loja é aberta via ngrok/Cloudflare |

Passos resumidos:

1. Preencher `MERCADOPAGO_TEST_PAYER_EMAIL` no `.env` com o e-mail `@testuser.com`.
2. No plugin, modo de teste **desligado** (usar `init_point` / www, não sandbox).
3. Expor a loja com ngrok e gravar o domínio em `_mp_custom_domain` no WordPress.
4. Pagar logado na conta de teste, com **Saldo em conta** ou cartão de teste.
5. Conferir se o pedido vai para **Processando**.

Sem a marca de usuário de teste, o plugin manda `sponsor_id` e o Mercado Pago recusa o pagamento do comprador de teste.

## Pagamento no checkout

- **Mercado Pago (oficial):** meio de cobrança real do teste.
- **AMpratas — Pagamentos:** gateway próprio em modo demonstração (grava o pedido, não cobra). Desative em produção.

## O que vem pronto

- Tema `ampratas`
- WooCommerce + categorias + produtos demo
- SMTP via Mailtrap (`MAIL_*` no `.env`)
