<?php
/**
 * Teste puro (sem WordPress) do padrão de build dos workflows.
 *
 * Regras (mesmo padrão de payment-gateway-pix-for-givewp):
 *  - PHP do CI igual ao mínimo suportado pelo plugin: 8.1
 *  - PLUGIN_NAME igual ao slug publicado no wp.org
 *  - .po/.mo/.json são insumo de tradução: saem do pacote, só o .pot vai
 *
 * Rodar: php tests/php/build-workflow.test.php
 */

$dir = dirname(__DIR__, 2);
$main = $dir . '/.github/workflows/main.yml';
$release = $dir . '/.github/workflows/wordpressRelease.yml';

$passed = 0;
$failed = 0;
$failLabels = array();

function check(string $label, bool $ok, string $detail = ''): void
{
    global $passed, $failed, $failLabels;

    if ($ok) {
        ++$passed;
        return;
    }

    ++$failed;
    $failLabels[] = $label . ('' !== $detail ? ' (' . $detail . ')' : '');
}

$expectedSlug = 'payment-gateway-e-rede-for-givewp';
$expectedPhp = '8.1';

foreach (array('main' => $main, 'release' => $release) as $label => $file) {
    check($label . '_exists', file_exists($file));

    $source = file_exists($file) ? (string) file_get_contents($file) : '';

    check(
        $label . '_php_version',
        false !== strpos($source, 'PHP_VERSION: "' . $expectedPhp . '"'),
        'esperado ' . $expectedPhp
    );

    check(
        $label . '_no_old_php',
        false === strpos($source, 'PHP_VERSION: "7.4"')
    );

    foreach (array('po', 'mo', 'json') as $ext) {
        check(
            $label . '_strips_' . $ext,
            false !== strpos($source, '/languages/*.' . $ext)
        );
    }

    check(
        $label . '_keeps_pot',
        false === strpos($source, '/languages/*.pot')
    );
}

$mainSource = file_exists($main) ? (string) file_get_contents($main) : '';
check(
    'main_plugin_name_is_slug',
    false !== strpos($mainSource, 'PLUGIN_NAME: ' . $expectedSlug),
    'esperado ' . $expectedSlug
);

echo 'checks=' . ($passed + $failed) . ' passed=' . $passed . ' failed=' . $failed . "\n";
foreach ($failLabels as $label) {
    echo 'FAIL ' . $label . "\n";
}

exit($failed > 0 ? 1 : 0);
