<?php
/**
 * Teste puro (sem WordPress) da consistência dos headers do readme.
 *
 * O Plugin Check acusa dois erros que só existem quando o readme discorda do
 * header do plugin:
 *   - outdated_tested_upto_header
 *   - readme_mismatched_header_requires_php
 *
 * Este teste reproduz a regra antes do checker rodar.
 *
 * Rodar: php tests/php/readme-headers.test.php
 */

$dir = dirname(__DIR__, 2);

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

function headerValue(string $file, string $field): string
{
    $source = (string) file_get_contents($file);
    if (1 !== preg_match('/^\s*\*\s*' . preg_quote($field, '/') . ':\s*(.+)$/m', $source, $m)) {
        return '';
    }

    return trim($m[1]);
}

function readmeValue(string $file, string $field): string
{
    $source = (string) file_get_contents($file);
    if (1 !== preg_match('/^' . preg_quote($field, '/') . ':\s*(.+)$/m', $source, $m)) {
        return '';
    }

    return trim($m[1]);
}

// Versões mínimas alvo do plugin.
const MIN_REQUIRES_AT_LEAST = '6.9';
const MIN_REQUIRES_PHP = '8.1';
const MIN_TESTED_UP_TO = '7.1';

$mainFile = $dir . '/payment-erede-for-givewp.php';
$readme = $dir . '/README.txt';

$headerAtLeast = headerValue($mainFile, 'Requires at least');
$headerPhp = headerValue($mainFile, 'Requires PHP');
$headerVersion = headerValue($mainFile, 'Version');

$readmeAtLeast = readmeValue($readme, 'Requires at least');
$readmePhp = readmeValue($readme, 'Requires PHP');
$readmeTested = readmeValue($readme, 'Tested up to');
$readmeStable = readmeValue($readme, 'Stable tag');

check('readme_has_requires_at_least', '' !== $readmeAtLeast);
check('readme_has_requires_php', '' !== $readmePhp);
check('readme_has_tested_up_to', '' !== $readmeTested);
check('readme_has_stable_tag', '' !== $readmeStable);

check(
    'requires_at_least_matches_header',
    $readmeAtLeast === $headerAtLeast,
    'readme=' . $readmeAtLeast . ' header=' . $headerAtLeast
);

check(
    'requires_at_least_is_minimum',
    $readmeAtLeast === MIN_REQUIRES_AT_LEAST,
    'readme=' . $readmeAtLeast . ' alvo=' . MIN_REQUIRES_AT_LEAST
);

check(
    'requires_php_matches_header',
    $readmePhp === $headerPhp,
    'readme=' . $readmePhp . ' header=' . $headerPhp
);

check(
    'requires_php_is_minimum',
    $readmePhp === MIN_REQUIRES_PHP,
    'readme=' . $readmePhp . ' alvo=' . MIN_REQUIRES_PHP
);

check(
    'tested_up_to_not_outdated',
    '' !== $readmeTested && version_compare($readmeTested, MIN_TESTED_UP_TO, '>='),
    'readme=' . $readmeTested . ' minimo=' . MIN_TESTED_UP_TO
);

// O wp.org rejeita patch em Tested up to (invalid_tested_upto_minor):
// o campo aceita apenas major.minor, ex: 7.1 e nunca 7.1.5.
check(
    'tested_up_to_is_major_minor',
    (bool) preg_match('/^\d+\.\d+$/', $readmeTested),
    'readme=' . $readmeTested
);

check(
    'stable_tag_matches_version',
    $readmeStable === $headerVersion,
    'stable=' . $readmeStable . ' header=' . $headerVersion
);

echo 'checks=' . ($passed + $failed) . ' passed=' . $passed . ' failed=' . $failed . "\n";
foreach ($failLabels as $label) {
    echo 'FAIL ' . $label . "\n";
}

exit($failed > 0 ? 1 : 0);
