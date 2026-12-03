<?php
/**
 * Teste puro (sem WordPress) do nome de exibição do plugin.
 *
 * Contexto: o E-Rede passou a se chamar "Rede Itaú Checkout for GiveWP".
 * Slug, pasta e text domain não mudam, então nada de tradução ou update quebra.
 *
 * Rodar: php tests/php/plugin-name.test.php
 */

$dir = dirname(__DIR__, 2);
$newName = "Rede Ita\u{00fa} Checkout for GiveWP";
$oldNames = array(
    'Payment Gateway E-Rede for GiveWP',
    'Gateway Payment E-Rede for GiveWP',
);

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

function headerValue(string $file, string $field): string
{
    if (! file_exists($file)) {
        return '';
    }

    $source = (string) file_get_contents($file);
    if (false === preg_match('/^\s*\*\s*' . preg_quote($field, '/') . ':\s*(.+)$/m', $source, $m)) {
        return '';
    }

    return trim($m[1]);
}

function pluginSourceText(string $dir): string
{
    $buffer = '';
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)
    );

    foreach ($iterator as $file) {
        $path = $file->getPathname();
        $relative = ltrim(str_replace($dir, '', $path), '/');

        if (preg_match('#^(vendor|tests|node_modules|\.git)/#', $relative)) {
            continue;
        }
        if (! preg_match('/\.(php|md|txt)$/', $relative)) {
            continue;
        }
        $buffer .= "\n" . (string) file_get_contents($path);
    }

    return $buffer;
}

$mainFile = $dir . '/payment-erede-for-givewp.php';

check('header_name', $newName === headerValue($mainFile, 'Plugin Name'));
check('text_domain', 'payment-gateway-e-rede-for-givewp' === headerValue($mainFile, 'Text Domain'));
check('requires_plugins', 'give' === headerValue($mainFile, 'Requires Plugins'));

$readme = (string) file_get_contents($dir . '/README.txt');
check('readme_title', false !== strpos($readme, '=== ' . $newName . ' ==='));

$source = pluginSourceText($dir);
foreach ($oldNames as $i => $old) {
    check('old_name_' . $i, false === strpos($source, $old));
}

echo 'checks=' . ($passed + $failed) . ' passed=' . $passed . ' failed=' . $failed . "\n";
foreach ($failLabels as $label) {
    echo 'FAIL ' . $label . "\n";
}

exit($failed > 0 ? 1 : 0);
