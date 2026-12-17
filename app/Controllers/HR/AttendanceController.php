<?php

declare(strict_types=1);

namespace App\Controllers\HR;

use App\Libraries\Breadcrumb;
use App\Models\HR\HrAttendanceModel;
use App\Models\HR\HrWorkerScheduleModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Check-in/out por sesión y listado de horarios con filtro de fechas.
 */
class AttendanceController extends BaseHrController
{
    protected HrAttendanceModel $attendanceModel;
    protected HrWorkerScheduleModel $scheduleModel;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        $this->attendanceModel = new HrAttendanceModel();
        $this->scheduleModel   = new HrWorkerScheduleModel();
    }

    public function index(): string
    {
        $this->setViewSuccess('Asistencia');
        $this->setPageTittleAhead('Asistencia', 'Check-in / Check-out y horarios');

        $crumb = new Breadcrumb([]);
        $this->viewData['breadcrumb'] = $crumb->getBreadCrumbHtml([
            'Inicio'    => route_to('dashboard.index'),
            'RR.HH'     => route_to('hr.workers'),
            'Asistencia'=> '',
        ]);

        $this->viewData['response'] = [
            'users'      => $this->attendanceModel->listUsersForFilter(),
            'today_open' => $this->attendanceModel->todaysOpenForUser((int) auth()->id()),
        ];

        return $this->renderLayout('Layouts/user_loggedin_layout', 'HR/attendance_index');
    }

    public function list_ajax(): ResponseInterface
    {
        $this->assertAjaxPost();

        $post = $this->request->getPost();
        $list = $this->attendanceModel->get_datatables($post);
        $data = [];

        foreach ($list as $row) {
            $row = (array) $row;
            $in  = ! empty($row['check_in_at']) ? date('d/m/Y H:i', strtotime($row['check_in_at'])) : '—';
            $out = ! empty($row['check_out_at']) ? date('d/m/Y H:i', strtotime($row['check_out_at'])) : 'Abierto';
            $data[] = [
                ! empty($row['work_date']) ? date('d/m/Y', strtotime($row['work_date'])) : '—',
                esc($row['worker_name'] ?: ($row['username'] ?? '—'))
                    . (! empty($row['employee_number']) ? '<div class="small text-muted">' . esc($row['employee_number']) . '</div>' : ''),
                $in,
                $out,
                esc($row['shift_name'] ?? '—'),
                esc($row['source_in'] ?? ''),
            ];
        }

        return $this->jsonWithCsrf([
            'draw'            => (int) ($post['draw'] ?? 0),
            'recordsTotal'    => $this->attendanceModel->count_all(),
            'recordsFiltered' => $this->attendanceModel->count_filtered($post),
            'data'            => $data,
        ]);
    }

    public function schedules_ajax(): ResponseInterface
    {
        $this->assertAjaxPost();

        $post = $this->request->getPost();
        $list = $this->scheduleModel->get_datatables($post);
        $data = [];

        foreach ($list as $row) {
            $row = is_array($row) ? $row : (array) $row;
            $data[] = [
                esc($row['worker_name'] ?? '—'),
                esc($row['shift_name'] ?? '—'),
                ! empty($row['start_date']) ? date('d/m/Y', strtotime($row['start_date'])) : '—',
                ! empty($row['start_time']) ? substr((string) $row['start_time'], 0, 5) : '—',
                ! empty($row['end_time']) ? substr((string) $row['end_time'], 0, 5) : '—',
                esc($row['work_days'] ?? '—'),
            ];
        }

        return $this->jsonWithCsrf([
            'draw'            => (int) ($post['draw'] ?? 0),
            'recordsTotal'    => $this->scheduleModel->count_all(),
            'recordsFiltered' => $this->scheduleModel->count_filtered($post),
            'data'            => $data,
        ]);
    }

    /**
     * Check-out de la jornada abierta y cierre de sesión Shield.
     */
    public function checkoutLogout()
    {
        $userId = (int) auth()->id();
        $closed = $this->attendanceModel->checkOutOnLogout($userId);

        if ($closed) {
            $this->activityLogModel->logActivity(
                'hr_checkout',
                'Check-out al cerrar sesión (usuario ID ' . $userId . ')',
                $userId
            );
        }

        return redirect()->to(route_to('logout'));
    }

    public function clockStatus(): ResponseInterface
    {
        if (! $this->request->isAJAX()) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $userId = (int) auth()->id();
        $row    = $this->attendanceModel->todaysRowForUser($userId);
        $this->setOutputSuccess('OK', [
            'mode'        => \App\Libraries\HrAttendancePolicy::mode(),
            'now'         => date('c'),
            'ip'          => $this->request->getIPAddress(),
            'today'       => $row,
            'can_punch_for_others' => auth()->user()?->can('hr.edit') ?? false,
            'users'       => auth()->user()?->can('hr.edit') ? $this->attendanceModel->listUsersForFilter() : [],
        ]);

        return $this->jsonWithCsrf($this->outputData);
    }

    public function punchAjax(): ResponseInterface
    {
        $this->assertAjaxPost();

        $action = (string) $this->request->getPost('action');
        $userId = (int) auth()->id();
        $forId  = (int) $this->request->getPost('user_id');
        if ($forId > 0 && $forId !== $userId) {
            if (! auth()->user()?->can('hr.edit')) {
                $this->setOutputError('No puedes marcar asistencia de otro trabajador.');
                return $this->jsonWithCsrf($this->outputData);
            }
            $userId = $forId;
        }

        $result = $this->attendanceModel->punch($userId, $action, [
            'ip'         => $this->request->getIPAddress(),
            'user_agent' => (string) $this->request->getUserAgent(),
            'lat'        => $this->request->getPost('lat'),
            'lng'        => $this->request->getPost('lng'),
            'timezone'   => (string) $this->request->getPost('timezone'),
        ]);

        if ($result['ok']) {
            $this->activityLogModel->logActivity(
                $action === 'in' ? 'hr_checkin' : 'hr_checkout',
                'Marcó ' . ($action === 'in' ? 'entrada' : 'salida') . ' (usuario ID ' . $userId . ') IP ' . $this->request->getIPAddress()
            );
            $this->setOutputSuccess($result['message'], $result['row']);
        } else {
            $this->setOutputError($result['message']);
        }

        return $this->jsonWithCsrf($this->outputData);
    }
}
