<?php

declare(strict_types=1);

/**
 * php tests/smoke_hr_admin_payroll.php
 */

$failed = 0;
$root   = dirname(__DIR__);

function hr_ok(bool $cond, string $message): void
{
    global $failed;
    if ($cond) {
        fwrite(STDOUT, "  [OK]    {$message}\n");

        return;
    }

    $failed++;
    fwrite(STDERR, "  [FAIL]  {$message}\n");
}

$routes = file_get_contents($root . '/app/Config/Routes.php');
hr_ok(str_contains($routes, "permission:admin.manage-users"), 'rutas de usuarios con permission');
hr_ok(str_contains($routes, "as' => 'hr.attendance.index"), 'ruta asistencia nombrada');
hr_ok(str_contains($routes, 'checkout-logout'), 'ruta checkout-logout');
hr_ok(str_contains($routes, "permission:admin.manage-users") && str_contains($routes, 'user.permission'), 'addPermission con filtro');

$alert = file_get_contents($root . '/app/Libraries/AlertService.php');
hr_ok(str_contains($alert, 'auth_permissions_users'), 'AlertService usa tabla Shield auth_permissions_users');
hr_ok(str_contains($alert, 'groupsGrantingPermission'), 'AlertService resuelve grupos con matrix');
hr_ok(! str_contains($alert, 'auth_users_permissions'), 'ya no consulta auth_users_permissions');

$events = file_get_contents($root . '/app/Config/Events.php');
hr_ok(str_contains($events, 'checkInOnLogin'), 'login dispara check-in');
hr_ok(str_contains($events, 'checkOutOnLogout'), 'logout dispara check-out');

$entrySrc = file_get_contents($root . '/app/Models/HR/HrPayrollEntryModel.php');
hr_ok(str_contains($entrySrc, "'tarjeta', 'card'"), 'mapa tarjeta → card');
hr_ok(str_contains($entrySrc, "methodUsesAccount"), 'transferencia/tarjeta usan cuenta');
hr_ok(str_contains($entrySrc, "methodUsesCheck"), 'cheque usa serial');

$migA = $root . '/app/Database/Migrations/HR/2026-12-17-130000_CreateHrAttendance.php';
$migB = $root . '/app/Database/Migrations/HR/2026-12-17-130100_AlterHrPayrollAndEmploymentPayment.php';
hr_ok(is_file($migA) && is_file($migB), 'migraciones de asistencia y pago en disco');

fwrite(STDOUT, $failed === 0 ? "\nTodos los checks OK.\n" : "\nFallos: {$failed}\n");
exit($failed === 0 ? 0 : 1);
