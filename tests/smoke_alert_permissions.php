<?php

declare(strict_types=1);

$failed = 0;
$root   = dirname(__DIR__);

function al_ok(bool $cond, string $message): void
{
    global $failed;
    if ($cond) {
        fwrite(STDOUT, "  [OK]    {$message}\n");

        return;
    }

    $failed++;
    fwrite(STDERR, "  [FAIL]  {$message}\n");
}

$ctrl = file_get_contents($root . '/app/Controllers/System/AlertController.php');
$svc  = file_get_contents($root . '/app/Libraries/AlertService.php');
$plug = file_get_contents($root . '/app/Libraries/PluginSystem/PluginManager.php');

al_ok(str_contains($ctrl, "can('hr.view')") && str_contains($ctrl, '_detectWorkersMissingNss'), 'NSS/expediente solo si hr.view|edit|employees');
al_ok(str_contains($ctrl, "can('hr.manage-payroll')") && str_contains($ctrl, '_detectPendingPayrolls'), 'nómina pendiente solo hr.manage-payroll');
al_ok(str_contains($ctrl, "_safeDetect('_detectPendingPayrolls', 'hr.manage-payroll')"), 'nómina lleva required_permission');
al_ok(str_contains($ctrl, 'filterForUser($user, $alerts)'), '_detectAll filtra otra vez por permiso');
al_ok(str_contains($svc, 'function userMaySeeAlert'), 'AlertService::userMaySeeAlert');
al_ok(str_contains($svc, "\$ref === 'incidence'"), 'incidencia personal no exige hr.view');
al_ok(str_contains($svc, 'filterForUser($user, $alerts)'), 'historial almacenado filtrado');
al_ok(str_contains($plug, 'filterForUser($user, $alerts)'), 'plugins alert.detect filtrados por permiso');
al_ok(! str_contains($svc, 'if (empty($alert->required_permission))') || str_contains($svc, 'permissionsForModule'), 'ya no se muestran alertas de área sin permiso por campo vacío');

fwrite(STDOUT, $failed === 0 ? "\nTodos los checks OK.\n" : "\nFallos: {$failed}\n");
exit($failed === 0 ? 0 : 1);
