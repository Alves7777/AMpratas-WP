<?php

/**
 * Plugin Name: AMpratas Mercado Pago test seller
 * Description: Marca o vendedor como usuário de teste quando a loja está em teste. O plugin só omite o sponsor_id nesse caso, e o checkout com sponsor_id recusa o pagamento do comprador de teste.
 */

if (! defined('ABSPATH')) {
    exit;
}

add_action('plugins_loaded', static function (): void {
    $testPayer = (string) getenv('MERCADOPAGO_TEST_PAYER_EMAIL');
    if ($testPayer === '') {
        return;
    }

    $current = get_option('_test_user_v1');
    if ($current === true || $current === 1 || $current === '1') {
        return;
    }

    update_option('_test_user_v1', true);
}, 20);
