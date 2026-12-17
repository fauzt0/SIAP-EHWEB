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
$migC = $root . '/app/Database/Migrations/HR/2026-12-17-140000_HrDocumentTypesRequired.php';
hr_ok(is_file($migA) && is_file($migB), 'migraciones de asistencia y pago en disco');
hr_ok(is_file($migC) && str_contains((string) file_get_contents($migC), 'is_required'), 'migración tipos de documento requeridos');

$vac = file_get_contents($root . '/app/Controllers/HR/WorkerVacationController.php');
hr_ok(str_contains($vac, 'logActivity') && str_contains($vac, 'requestMyVacation'), 'vacaciones: bitácora y solicitud del trabajador');

$doc = file_get_contents($root . '/app/Controllers/HR/WorkerDocumentController.php');
hr_ok(str_contains($doc, 'upload_worker_document') && str_contains($doc, 'delete_worker_document'), 'documentos: bitácora en mutaciones');

$tpl = file_get_contents($root . '/app/Controllers/HR/ContractTemplateController.php');
hr_ok(str_contains($tpl, 'create_contract_template') && str_contains($tpl, 'delete_contract_template'), 'plantillas: bitácora en save/delete');

$routes = file_get_contents($root . '/app/Config/Routes.php');
hr_ok(str_contains($routes, 'WorkerDocumentController::addDocumentAjax'), 'carga de documentos apunta al controlador correcto');
hr_ok(str_contains($routes, 'hr.my_vacations.request'), 'ruta de solicitud de vacaciones del usuario');
hr_ok(str_contains($routes, 'hr.incidences.index') && str_contains($routes, 'hr.incidences.listAjax'), 'tabla de incidencias con list-ajax');
hr_ok(str_contains($routes, 'hr.my_incidences.request'), 'solicitud de incidencias del trabajador');
hr_ok(str_contains($routes, 'hr.clock.status') && str_contains($routes, 'hr.clock.punch'), 'rutas del reloj checador');
hr_ok(str_contains($routes, 'hr.incidences.file'), 'descarga de adjuntos de incidencia');

$incModel = file_get_contents($root . '/app/Models/HR/HrIncidenceModel.php');
hr_ok(str_contains($incModel, "'vacaciones'") && str_contains($incModel, 'DataTableTrait'), 'incidencias incluyen vacaciones y DataTable');

$incMig = $root . '/app/Database/Migrations/HR/2026-12-17-150000_HrIncidencesAndDefaultShift.php';
hr_ok(is_file($incMig) && str_contains((string) file_get_contents($incMig), '10:00:00'), 'migración turno 10-19 e incidencias');
hr_ok(is_file($root . '/app/Database/Seeds/HR/HrDefaultScheduleSeeder.php'), 'seeder de horario por defecto');

$alerts = file_get_contents($root . '/app/Controllers/System/AlertController.php');
hr_ok(str_contains($alerts, 'missing_names') && str_contains($alerts, "table('hr_vacations')"), 'alertas: docs faltantes nominados y vacaciones en hr_vacations');

fwrite(STDOUT, $failed === 0 ? "\nTodos los checks OK.\n" : "\nFallos: {$failed}\n");
exit($failed === 0 ? 0 : 1);
