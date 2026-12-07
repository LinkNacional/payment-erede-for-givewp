<?php
/**
 * Teste puro (sem WordPress) dos códigos de retorno aceitos como sucesso.
 *
 * Contexto: no gateway de débito o switch de sucesso só tratava `200`, mas a
 * API v2 da Rede aprova com `returnCode '00'` (o gateway de crédito já usa
 * `00`). Quando o débito voltasse `00`, a doação caía no `default`, era
 * marcada como falha e "Success." aparecia como mensagem de erro.
 *
 * Rodar: php tests/php/debit-return-code.test.php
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

/**
 * Extrai os rótulos `case '...'` do switch de sucesso de um gateway.
 *
 * @return string[]
 */
function successCases(string $file): array
{
    if (! file_exists($file)) {
        return array();
    }

    $source = (string) file_get_contents($file);
    if (false === preg_match('/switch\s*\(\s*\$response->returnCode\s*\)\s*\{(.{0,1200})/s', $source, $m)) {
        return array();
    }

    preg_match_all('/case\s*\'([^\']+)\'/', $m[1], $labels);

    return $labels[1] ?? array();
}

$debitCases = successCases($dir . '/Public/LknpgPaymentEredeForGivewpDebitGateway.php');
$creditCases = successCases($dir . '/Public/LknpgPaymentEredeForGivewpCreditGateway.php');

// 1. Débito: `00` é aprovação da API v2 e precisa cair em PaymentComplete.
check('debit_accepts_00', in_array('00', $debitCases, true));

// 2. Débito: `200` continua aceito (nada que já funcionava pode quebrar).
check('debit_keeps_200', in_array('200', $debitCases, true));

// 3. Débito: 3DS segue sendo pendência, não sucesso.
check('debit_keeps_220', in_array('220', $debitCases, true));

// 4. Crédito permanece igual.
check('credit_accepts_00', in_array('00', $creditCases, true));
check('credit_keeps_220', in_array('220', $creditCases, true));

echo 'checks=' . ($passed + $failed) . ' passed=' . $passed . ' failed=' . $failed . "\n";
foreach ($failLabels as $label) {
    echo 'FAIL ' . $label . "\n";
}

exit($failed > 0 ? 1 : 0);
