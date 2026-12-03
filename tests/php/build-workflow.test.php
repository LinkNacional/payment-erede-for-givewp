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

// Release body: o workflow precisa gerar e publicar o texto da release.
// Sem bodyFile/body o GitHub publica a release vazia (defeito encontrado
// comparando com payment-gateway-pix-for-givewp e lkn-mercadopago-for-givewp).
$scripts = $dir . '/.github/scripts/generate-release-body.sh';
$template = $dir . '/.github/release-body-template.md';

check('release_body_script_exists', file_exists($scripts));
check('release_body_template_exists', file_exists($template));
check(
    'main_generates_release_body',
    false !== strpos($mainSource, 'generate-release-body.sh')
);
check(
    'main_publishes_release_body',
    false !== strpos($mainSource, 'bodyFile: "dist/release-body.md"'),
    'release sairia sem body'
);

if (file_exists($template)) {
    $tpl = (string) file_get_contents($template);
    foreach (array('TESTED_UP', 'STABLE_TAG', 'VERSION_SUMMARY', 'REQUIRES_PHP', 'REQUIRES_WP') as $ph) {
        check('template_has_' . strtolower($ph), false !== strpos($tpl, '${' . $ph . '}'));
    }
}

echo 'checks=' . ($passed + $failed) . ' passed=' . $passed . ' failed=' . $failed . "\n";
foreach ($failLabels as $label) {
    echo 'FAIL ' . $label . "\n";
}

exit($failed > 0 ? 1 : 0);
