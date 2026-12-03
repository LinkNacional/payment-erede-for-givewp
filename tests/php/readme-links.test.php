<?php
/**
 * Teste puro (sem WordPress) dos links do README.txt.
 *
 * Regra: na área visível do readme (Description até Changelog), toda menção a
 * GiveWP ou WordPress precisa estar dentro de um link, e os links apontam para
 * o site da Link Nacional — mesmo padrão de payment-gateway-pix-for-givewp,
 * fee-recovery-for-givewp e lkn-mercadopago-for-givewp.
 *
 * O changelog fica de fora: entradas históricas não são reescritas.
 *
 * Rodar: php tests/php/readme-links.test.php
 */

$dir = dirname(__DIR__, 2);
$readme = $dir . '/README.txt';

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

function sliceBody(string $content): string
{
    $start = strpos($content, '== Description ==');
    $end = strpos($content, '== Changelog ==');
    if (false === $start) {
        return '';
    }
    if (false === $end || $end < $start) {
        return substr($content, $start);
    }

    return substr($content, $start, $end - $start);
}

function stripLinks(string $text): string
{
    return (string) preg_replace('/\[[^\]]*\]\([^)]*\)/', '', $text);
}

function countPlain(string $text, string $word): int
{
    return preg_match_all('/' . preg_quote($word, '/') . '/', stripLinks($text));
}

$content = (string) file_get_contents($readme);
$body = sliceBody($content);

check('readme_exists', '' !== $content);
check('body_found', '' !== $body);

check('givewp_link_present', false !== strpos($body, '[GiveWP](https://www.linknacional.com.br/wordpress/givewp/)'));
check('wordpress_link_present', false !== strpos($body, '[WordPress](https://www.linknacional.com.br/wordpress/)'));

check('no_wordpress_org_give_link', false === strpos($body, 'wordpress.org/plugins/give'));

check('givewp_all_linked', 0 === countPlain($body, 'GiveWP'));
check('wordpress_all_linked', 0 === countPlain($body, 'WordPress'));

echo 'checks=' . ($passed + $failed) . ' passed=' . $passed . ' failed=' . $failed . "\n";
foreach ($failLabels as $label) {
    echo 'FAIL ' . $label . "\n";
}

if ($failed > 0 && '' !== $body) {
    foreach (array('GiveWP', 'WordPress') as $word) {
        if (preg_match_all('/(.{0,50})(' . $word . ')(.{0,30})/', stripLinks($body), $m, PREG_SET_ORDER)) {
            foreach ($m as $hit) {
                echo '  plain ' . $word . ': ...' . trim($hit[1]) . '[' . $hit[2] . ']' . trim($hit[3]) . "...\n";
            }
        }
    }
}

exit($failed > 0 ? 1 : 0);
