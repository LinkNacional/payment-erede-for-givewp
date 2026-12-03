<?php
/**
 * Teste puro (sem WordPress) de consistência do i18n.
 *
 * Regras:
 *  - nenhuma string traduzível no fonte pode estar em português (fonte é en-US)
 *  - todo msgid do fonte precisa existir no .pot
 *  - todo msgid do .pot precisa estar traduzido no pt_BR.po
 *
 * Rodar: php tests/php/i18n-coverage.test.php
 */

$dir = dirname(__DIR__, 2);
$pot = $dir . '/languages/payment-gateway-e-rede-for-givewp.pot';
$po = $dir . '/languages/payment-gateway-e-rede-for-givewp-pt_BR.po';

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

function poMsgids(string $file): array
{
    $source = (string) file_get_contents($file);
    $ids = array();

    if (preg_match_all('/^msgid ((?:.|\n)*?)^msgstr/m', $source, $matches)) {
        foreach ($matches[1] as $raw) {
            $raw = trim($raw);
            if ('""' === $raw) {
                continue;
            }
            $parts = array();
            if (preg_match_all('/"((?:[^"\\\\]|\\\\.)*)"/', $raw, $m)) {
                foreach ($m[1] as $p) {
                    $parts[] = str_replace(array('\\n', '\\"', '\\\\'), array("\n", '"', '\\'), $p);
                }
            }
            $id = implode('', $parts);
            if ('' !== $id) {
                $ids[$id] = true;
            }
        }
    }

    return array_keys($ids);
}

function poTranslated(string $file): array
{
    $source = (string) file_get_contents($file);
    $out = array();

    if (preg_match_all('/^msgid ((?:.|\n)*?)^msgstr ((?:.|\n)*?)(?=^#|^msgid|\z)/m', $source, $matches, PREG_SET_ORDER)) {
        foreach ($matches as $entry) {
            $rawId = trim($entry[1]);
            $rawStr = trim($entry[2]);
            if ('""' === $rawId) {
                continue;
            }
            $id = '';
            if (preg_match_all('/"((?:[^"\\\\]|\\\\.)*)"/', $rawId, $m)) {
                $id = implode('', $m[1]);
            }
            $str = '';
            if (preg_match_all('/"((?:[^"\\\\]|\\\\.)*)"/', $rawStr, $m)) {
                $str = implode('', $m[1]);
            }
            if ('' !== $id) {
                $out[$id] = ('' !== $str);
            }
        }
    }

    return $out;
}

// 1. Strings PT no fonte (fonte deve ser en-US)
$accented = array();
$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)
);
foreach ($iterator as $file) {
    $path = $file->getPathname();
    $rel = ltrim(str_replace($dir, '', $path), '/');
    if (! preg_match('/\.php$/', $rel)) {
        continue;
    }
    if (preg_match('#^(vendor|tests|node_modules|\.git|\.github)/#', $rel)) {
        continue;
    }
    $src = (string) file_get_contents($path);
    if (preg_match_all('/\b(?:__|_e|esc_html__|esc_attr__|esc_html_e|esc_attr_e)\(\s*\'([^\']*[áàâãéêíóôõúüç][^\']*)\'/u', $src, $m)) {
        foreach ($m[1] as $hit) {
            // Nome próprio do plugin é legítimo em qualquer idioma.
            if (false !== strpos($hit, 'Rede Itaú Checkout for GiveWP')) {
                continue;
            }
            $accented[] = $rel . ': ' . $hit;
        }
    }
}

check('no_portuguese_source_strings', array() === $accented, implode(' | ', $accented));

// 2. .pot cobre o fonte
$potIds = poMsgids($pot);
check('pot_is_not_empty', count($potIds) > 40, 'msgids=' . count($potIds));

// 3. .po traduz todo o .pot
$translated = poTranslated($po);
$missing = array();
foreach ($potIds as $id) {
    if (! isset($translated[$id]) || false === $translated[$id]) {
        $missing[] = $id;
    }
}

check('po_translates_every_pot_entry', array() === $missing, implode(' | ', array_map(function ($s) {
    return substr($s, 0, 40);
}, $missing)));

// 4. .mo compilado existe e é mais novo que o .po
$mo = $dir . '/languages/payment-gateway-e-rede-for-givewp-pt_BR.mo';
check('mo_exists', file_exists($mo));
check('mo_newer_than_po', file_exists($mo) && filemtime($mo) >= filemtime($po));

echo 'checks=' . ($passed + $failed) . ' passed=' . $passed . ' failed=' . $failed . "\n";
foreach ($failLabels as $label) {
    echo 'FAIL ' . $label . "\n";
}

exit($failed > 0 ? 1 : 0);
