<?php

declare(strict_types=1);

/**
 * Comprobaciones estáticas del Market de plugins (fase B).
 * php tests/smoke_plugin_market.php
 */

$failed = 0;

function pm_ok(bool $cond, string $message): void
{
    global $failed;
    if ($cond) {
        fwrite(STDOUT, "  [OK]    {$message}\n");

        return;
    }

    $failed++;
    fwrite(STDERR, "  [FAIL]  {$message}\n");
}

$view = file_get_contents(dirname(__DIR__) . '/app/Views/Admin/plugins_market.php');
$ctrl = file_get_contents(dirname(__DIR__) . '/app/Controllers/Admin/PluginMarketController.php');
$routes = file_get_contents(dirname(__DIR__) . '/app/Config/Routes.php');

pm_ok(is_string($view) && str_contains($view, 'id="csrf_token"'), 'vista: input CSRF en main');
pm_ok(is_string($view) && str_contains($view, '<main class="content">'), 'vista: wrapper main.content (§14)');
pm_ok(is_string($view) && ! str_contains($view, 'confirm('), 'vista: sin confirm() nativo');
pm_ok(is_string($view) && str_contains($view, "purgeText.value !== 'ELIMINAR'"), 'vista: purga exige ELIMINAR');
pm_ok(is_string($view) && str_contains($view, 'id="modalPurge"'), 'vista: modal de purga');
pm_ok(is_string($view) && str_contains($view, 'id="modalUninstall"'), 'vista: modal de desinstalación');
pm_ok(is_string($view) && str_contains($view, 'id="modalRestore"'), 'vista: modal de restauración');
pm_ok(is_string($view) && str_contains($view, 'notifyShow'), 'vista: notifyShow para feedback');
pm_ok(is_string($view) && str_contains($view, "headerName] = el.value"), 'vista: CSRF en cabecera fetch');
pm_ok(is_string($view) && str_contains($view, 'X-Requested-With'), 'vista: X-Requested-With para isAJAX');
pm_ok(is_string($view) && str_contains($view, 'data.backup_id'), 'vista: ofrece restaurar si hay backup_id');

pm_ok(is_string($ctrl) && str_contains($ctrl, "getPost('confirmation') !== 'ELIMINAR'"), 'controlador: purga confirma ELIMINAR');
pm_ok(is_string($ctrl) && str_contains($ctrl, "payload['backup_id']"), 'controlador: backup_id en JSON de error');
pm_ok(is_string($ctrl) && str_contains($ctrl, 'assertAjaxPost'), 'controlador: POST AJAX');
pm_ok(is_string($ctrl) && str_contains($ctrl, 'logActivity'), 'controlador: bitácora');

pm_ok(is_string($routes) && str_contains($routes, 'admin.plugins.purge'), 'rutas: alias admin.plugins.purge');
pm_ok(is_string($routes) && str_contains($routes, 'permission:admin.manage-plugins'), 'rutas: permiso Shield');

if ($failed > 0) {
    fwrite(STDERR, "Market plugins: {$failed} comprobación(es) en rojo\n");
    exit(1);
}

fwrite(STDOUT, "Market plugins: comprobaciones estáticas en verde\n");
exit(0);
