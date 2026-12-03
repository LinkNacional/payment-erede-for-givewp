<?php
/**
 * Teste puro (sem WordPress) das dependencias npm.
 *
 * Regras:
 *  - package.json declara overrides para todo pacote com advisory conhecido
 *  - o package-lock.json resolve cada um na versao segura (nunca abaixo)
 *  - nenhuma versao travada fura a faixa que o pacote pai exige
 *
 * Rodar: php tests/php/npm-deps.test.php
 */

$dir = dirname(__DIR__, 2);
$pkg = json_decode((string) file_get_contents($dir . '/package.json'), true);
$lock = json_decode((string) file_get_contents($dir . '/package-lock.json'), true);

$passed = 0;
$failed = 0;
$fails = array();

function check(string $label, bool $ok, string $detail = ''): void
{
    global $passed, $failed, $fails;

    if ($ok) {
        ++$passed;
        return;
    }

    ++$failed;
    $fails[] = $label . ('' !== $detail ? ' (' . $detail . ')' : '');
}

/** Versao segura minima por pacote, conforme os advisories do Dependabot. */
$safe = array(
    'brace-expansion' => array('min' => '1.1.22', 'major' => 1),
    'minimatch' => array('min' => '3.1.5', 'major' => 3),
    'flatted' => array('min' => '3.5.1', 'major' => 3),
    'js-yaml' => array('min' => '4.3.2', 'major' => 4),
    'ajv' => array('min' => '6.15.0', 'major' => 6),
    'cross-spawn' => array('min' => '7.1.2', 'major' => 7),
);

$overrides = isset($pkg['overrides']) && is_array($pkg['overrides']) ? $pkg['overrides'] : array();
$devDeps = isset($pkg['devDependencies']) && is_array($pkg['devDependencies']) ? $pkg['devDependencies'] : array();

/** Compara duas versoes semver; devolve <0, 0 ou >0. */
function vercmp(string $a, string $b): int
{
    $pa = array_map('intval', explode('.', preg_replace('/[^0-9.].*$/', '', $a)));
    $pb = array_map('intval', explode('.', preg_replace('/[^0-9.].*$/', '', $b)));
    $n = max(count($pa), count($pb));
    for ($i = 0; $i < $n; ++$i) {
        $x = isset($pa[$i]) ? $pa[$i] : 0;
        $y = isset($pb[$i]) ? $pb[$i] : 0;
        if ($x !== $y) {
            return $x <=> $y;
        }
    }

    return 0;
}

$installed = array();
foreach ($lock['packages'] as $path => $meta) {
    if (false === strpos($path, 'node_modules/')) {
        continue;
    }
    $name = substr($path, strrpos($path, 'node_modules/') + strlen('node_modules/'));
    if (false !== strpos($name, '/')) {
        // pacote com escopo: @scope/name
        $parts = explode('/', $name);
        $name = $parts[0] . '/' . $parts[1];
    }
    if (isset($safe[$name]) && isset($meta['version'])) {
        $installed[$name] = $meta['version'];
    }
}

foreach ($safe as $name => $rule) {
    $current = isset($installed[$name]) ? $installed[$name] : '';
    check("lock_has_{$name}", '' !== $current, 'ausente no lock');
    if ('' === $current) {
        continue;
    }

    check(
        "lock_{$name}_at_least_{$rule['min']}",
        vercmp($current, $rule['min']) >= 0,
        "lock={$current} minimo={$rule['min']}"
    );

    check(
        "lock_{$name}_stays_major_{$rule['major']}",
        (int) explode('.', $current)[0] === $rule['major'],
        "lock={$current} major esperado={$rule['major']}"
    );
}

// Os transitivos precisam estar em overrides; o cross-spawn e direto.
foreach ($safe as $name => $rule) {
    $isDirect = isset($devDeps[$name]);
    $hasOverride = isset($overrides[$name]);

    check(
        "declared_{$name}",
        $isDirect || $hasOverride,
        $isDirect ? 'sem bump em devDependencies' : 'sem override'
    );

    if ($isDirect) {
        check(
            "direct_{$name}_pinned_safe",
            preg_match('/\d+\.\d+\.\d+/', $devDeps[$name], $m) && vercmp($m[0], $rule['min']) >= 0,
            "devDep={$devDeps[$name]} minimo={$rule['min']}"
        );
    }
}

echo 'checks=' . ($passed + $failed) . ' passed=' . $passed . ' failed=' . $failed . "\n";
foreach ($fails as $f) {
    echo 'FAIL ' . $f . "\n";
}

exit($failed > 0 ? 1 : 0);
