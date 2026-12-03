<?php
/**
 * Teste puro (sem WordPress) do redirect de sucesso.
 *
 * Contexto: o pós-pagamento do E-Rede caía na página de recibo antiga
 * (`?donation_id=`), que o Give já trata como depreciada e que arredonda o
 * valor pelo formatador legado. O caminho oficial desde o Give 3.0 é
 * `?givewp-route=donation-confirmation-receipt-view&receipt-id={purchase_key}`.
 *
 * Rodar: php tests/php/success-redirect.test.php
 */

$dir = dirname(__DIR__, 2);

$passed = 0;
$failed = 0;
$failLabels = array();

function check(string $label, bool $ok): void
{
    global $passed, $failed, $failLabels;

    if ($ok) {
        ++$passed;
        return;
    }

    ++$failed;
    $failLabels[] = $label;
}

$helperFile = $dir . '/Includes/LknpgPaymentEredeForGivewpHelper.php';
$publicFile = $dir . '/Public/LknpgPaymentEredeForGivewpPublic.php';
$mainFile = $dir . '/Includes/LknpgPaymentEredeForGivewp.php';

$helper = (string) file_get_contents($helperFile);
$public = (string) file_get_contents($publicFile);
$main = (string) file_get_contents($mainFile);

// 1. Existe um ponto único que monta a URL do recibo.
check(
    'helper_method_exists',
    false !== preg_match('/function\s+get_receipt_redirect_url\s*\(/', $helper)
);

// 2. Esse ponto usa a rota nova do Give.
check(
    'helper_uses_new_route',
    false !== strpos($helper, 'donation-confirmation-receipt-view')
);
check(
    'helper_uses_receipt_id',
    false !== strpos($helper, 'receipt-id')
);

// 3. Os dois redirects de sucesso delegam para o ponto único.
check(
    'public_uses_helper',
    false !== strpos($public, 'get_receipt_redirect_url')
);
check(
    'main_uses_helper',
    false !== strpos($main, 'get_receipt_redirect_url')
);

// 4. Nenhum redirect de sucesso antigo sobrou nesses arquivos.
check(
    'public_has_no_legacy_redirect',
    false === strpos($public, "give_get_success_page_uri() . '?donation_id='")
);
check(
    'main_has_no_legacy_redirect',
    false === strpos($main, "give_get_success_page_uri() . '?donation_id='")
);

echo 'checks=' . ($passed + $failed) . ' passed=' . $passed . ' failed=' . $failed . "\n";
foreach ($failLabels as $label) {
    echo 'FAIL ' . $label . "\n";
}

exit($failed > 0 ? 1 : 0);
