<?php

declare(strict_types=1);

/**
 * El listado de usuarios del núcleo no debe depender de POST de plugins.
 * php tests/smoke_users_core.php
 */

$failed = 0;

function uc_ok(bool $cond, string $message): void
{
    global $failed;
    if ($cond) {
        fwrite(STDOUT, "  [OK]    {$message}\n");

        return;
    }

    $failed++;
    fwrite(STDERR, "  [FAIL]  {$message}\n");
}

$usersView = (string) file_get_contents(dirname(__DIR__) . '/app/Views/Users/main_users.php');
$usersCtrl = (string) file_get_contents(dirname(__DIR__) . '/app/Controllers/Users/UserController.php');
$alerts    = (string) file_get_contents(dirname(__DIR__) . '/app/Controllers/System/AlertController.php');
$quick     = (string) file_get_contents(dirname(__DIR__) . '/plugins/NotasInternas/Views/quick_access.php');

uc_ok(str_contains($usersView, '<main class="content">'), 'usuarios: main.content (§14)');
uc_ok(str_contains($usersView, "route_to('users.list_ajax')"), 'usuarios: DataTables apunta a list_ajax del núcleo');
uc_ok(str_contains($usersView, 'xhr.dt'), 'usuarios: renovación CSRF DataTables (§2)');
uc_ok(str_contains($usersCtrl, 'function list_ajax'), 'UserController::list_ajax intacto');
uc_ok(str_contains($usersCtrl, 'PluginManager::permissionCatalog'), 'permisos de plugin solo en catálogo, no en el listado');
uc_ok(! str_contains($usersCtrl, 'NotasInternas'), 'UserController no importa el plugin');
uc_ok(str_contains($alerts, "fieldExists('end_date', 'hr_worker_schedules')"), 'alertas: end_date solo si existe en esquema');
uc_ok(str_contains($quick, "method: 'GET'"), 'plugin: widget no quema CSRF al cargar');

if ($failed > 0) {
    fwrite(STDERR, "{$failed} comprobaciones fallaron\n");
    exit(1);
}

fwrite(STDOUT, "Núcleo usuarios: comprobaciones locales en verde\n");
exit(0);
