<?php

declare(strict_types=1);

/**
 * Orquesta smokes de las fases A–D del sistema de plugins.
 * php tests/run_fases_ad.php
 */

$root = dirname(__DIR__);
$scripts = [
    'smoke_plugin_market.php',
    'smoke_plugin_000b.php',
    'smoke_notas_internas.php',
    'smoke_users_core.php',
    'smoke_plugin_cli.php',
];

$failed = 0;
foreach ($scripts as $script) {
    fwrite(STDOUT, "\n== {$script} ==\n");
    passthru('php ' . escapeshellarg($root . '/tests/' . $script), $code);
    if ($code !== 0) {
        $failed++;
        fwrite(STDERR, "  [FAIL]  {$script} salió {$code}\n");
    }
}

if ($failed > 0) {
    fwrite(STDERR, "\n{$failed} smoke(s) en rojo\n");
    exit(1);
}

fwrite(STDOUT, "\nFases A–D: todos los smokes de plugins en verde\n");
exit(0);
