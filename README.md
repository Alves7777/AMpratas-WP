# AMpratas — WordPress + WooCommerce (`main`)

Branch de **produção**. Testes locais e atalhos do Mercado Pago ficam na branch `develop`.

| Branch | Uso |
|--------|-----|
| `main` | Deploy / loja real |
| `develop` | Docker local, ngrok, comprador de teste |

## Deploy — o que o gestor precisa mudar

1. **Domínio HTTPS**  
   Publicar a loja no domínio real. Em `.env` / servidor: `WP_HOME` e `WP_SITEURL` = `https://seudominio.com`.

2. **Mercado Pago — conta real**  
   Em WooCommerce → Configurações → Mercado Pago, colar as credenciais de **produção** da conta da loja.  
   Modo de teste do plugin: **desligado**.

3. **Domínio do plugin**  
   Em `_mp_custom_domain` (ou painel do plugin), usar o mesmo domínio HTTPS da loja. Não usar ngrok.

4. **Só Mercado Pago no checkout**  
   Desativar o meio **Pix, cartão ou boleto** (gateway AMpratas em demonstração). Nesta branch ele já nasce desligado em instalação nova; em banco já existente, desligar no admin ou rodar `scripts/harden-production.sh`.

5. **Preços**  
   Restaurar preços de venda (no ambiente de teste a Pulseira Trevo Preto pode estar em R$ 1,00).

6. **E-mail**  
   SMTP real em `MAIL_*`. Confirmar em WooCommerce → E-mails o destinatário de “Novo pedido”.

7. **Acesso**  
   Trocar a senha do admin. Não publicar `ampratas123` nem senhas do Docker local.

8. **Plugins no servidor**  
   Além do tema `ampratas`: WooCommerce + plugin oficial **Mercado Pago**.

9. **Validação**  
   Pedido real de valor baixo → status **Processando**.

## Endurecer instalação já existente

```bash
docker compose run --rm --entrypoint sh wpcli /scripts/harden-production.sh
```

O script desliga o gateway demo, remove a marca de vendedor de teste e alinha `home` / `_mp_custom_domain` com `WP_HOME` (se for HTTPS e não for túnel).

## O que esta branch já removeu (em relação à develop)

- Troca de e-mail do comprador de teste (`inc/mercadopago-test.php`)
- Marca automática de vendedor de teste (`mu-plugins/ampratas-mercadopago-test-seller.php`)
- Variável `MERCADOPAGO_TEST_PAYER_EMAIL`
- Gateway AMpratas habilitado por padrão

Permanece o `mu-plugins/ampratas-public-url.php`: só age em hosts ngrok/Cloudflare; no domínio real não altera nada.

## Subir com Docker (homologação / máquina local)

```bash
git checkout main
cp -n .env.example .env
# preencha WP_HOME, WP_SITEURL e MAIL_*
docker compose up -d
docker compose logs -f wpcli
sh scripts/restore-uploads.sh
```

Credenciais locais padrão (só desenvolvimento): admin / `ampratas123` em http://localhost:8091/wp-admin.

## Pagamento

Use o **plugin oficial do Mercado Pago** (Checkout Pro).

O gateway **AMpratas — Pagamentos** no tema é opcional e, em produção, deve permanecer **desativado**, a menos que a API própria esteja configurada.
