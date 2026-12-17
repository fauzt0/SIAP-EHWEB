<?php

namespace App\Controllers\HR;

use App\Libraries\Breadcrumb;
use App\Models\HR\HrIncidenceModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class WorkerIncidenceController extends BaseHrController
{
    protected HrIncidenceModel $incidenceModel;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->incidenceModel = new HrIncidenceModel();
    }

    public function index(): string
    {
        $this->setViewSuccess('Incidencias');
        $this->setPageTittleAhead('Incidencias', 'Faltas, retardos, permisos y vacaciones');

        $crumb = new Breadcrumb([]);
        $this->viewData['breadcrumb'] = $crumb->getBreadCrumbHtml([
            'Inicio'      => route_to('dashboard.index'),
            'RR.HH'       => route_to('hr.workers'),
            'Incidencias' => '',
        ]);

        $this->viewData['response'] = [
            'workers' => $this->listActiveWorkers(),
            'types'   => HrIncidenceModel::TYPES,
        ];

        return $this->renderLayout('Layouts/user_loggedin_layout', 'HR/incidences_index');
    }

    public function listAjax(): ResponseInterface
    {
        $this->assertAjaxPost();

        $post = $this->request->getPost();
        $list = $this->incidenceModel->get_datatables($post);
        $data = [];
        $canEdit = auth()->user()?->can('hr.edit');

        foreach ($list as $row) {
            $type   = (string) $row->incidence_type;
            $status = (string) $row->status;
            $period = date('d/m/Y', strtotime((string) $row->date));
            if (! empty($row->end_date) && $row->end_date !== $row->date) {
                $period .= ' – ' . date('d/m/Y', strtotime((string) $row->end_date));
            }

            $statusBadge = match ($status) {
                'aprobado'  => '<span class="badge bg-success">Aprobado</span>',
                'rechazado' => '<span class="badge bg-danger">Rechazado</span>',
                'aplicado'  => '<span class="badge bg-dark">Aplicado</span>',
                default     => '<span class="badge bg-warning text-dark">Pendiente</span>',
            };

            $actions = '';
            if ($canEdit && $status === 'pendiente') {
                $actions .= '<button class="btn btn-sm btn-success me-1 btn-inc-status" data-id="' . (int) $row->id . '" data-status="aprobado" title="Aprobar"><i class="fas fa-check"></i></button>';
                $actions .= '<button class="btn btn-sm btn-danger me-1 btn-inc-status" data-id="' . (int) $row->id . '" data-status="rechazado" title="Rechazar"><i class="fas fa-times"></i></button>';
                if (in_array($type, ['falta', 'retardo'], true)) {
                    $actions .= '<button class="btn btn-sm btn-outline-dark btn-inc-status" data-id="' . (int) $row->id . '" data-status="aplicado" title="Aplicar a nómina"><i class="fas fa-calculator"></i></button>';
                }
            }

            $data[] = [
                $period,
                esc($row->worker_name ?: '—')
                    . (! empty($row->employee_number) ? '<div class="small text-muted">' . esc($row->employee_number) . '</div>' : ''),
                esc(HrIncidenceModel::typeLabel($type)),
                $statusBadge,
                esc((string) ($row->notes ?? '')) . $this->filesHtml((int) $row->id),
                $actions,
            ];
        }

        return $this->jsonWithCsrf([
            'draw'            => (int) ($post['draw'] ?? 0),
            'recordsTotal'    => $this->incidenceModel->count_all(),
            'recordsFiltered' => $this->incidenceModel->count_filtered($post),
            'data'            => $data,
        ]);
    }

    public function addIncidenceAjax(): ResponseInterface
    {
        $this->assertAjaxPost();

        $profileId = (int) $this->request->getPost('profile_id');
        $type      = (string) $this->request->getPost('incidence_type');
        $date      = (string) $this->request->getPost('date');
        $endDate   = (string) ($this->request->getPost('end_date') ?: $date);
        $applyNow  = $this->request->getPost('apply_now') === '1' && auth()->user()?->can('hr.edit');

        $data = [
            'profile_id'     => $profileId,
            'incidence_type' => $type,
            'date'           => $date,
            'end_date'       => $endDate,
            'justified'      => $this->request->getPost('justified') ? 1 : 0,
            'notes'          => $this->request->getPost('notes'),
            'status'         => $applyNow && in_array($type, ['falta', 'retardo'], true) ? 'aplicado' : 'pendiente',
            'created_by'     => user_id(),
        ];

        $newId = $this->incidenceModel->recordIncidence($data);
        if ($newId) {
            $this->storeIncidenceFiles((int) $newId);
            $this->activityLogModel->logActivity(
                'create_incidence',
                'Registró incidencia ' . $type . ' para profile_id: ' . $profileId . ' (fecha: ' . $date . ') ID ' . $newId
            );
            $this->setOutputSuccess('Incidencia registrada correctamente.');
        } else {
            $this->setOutputError('No se pudo registrar la incidencia.', $this->incidenceModel->errors());
        }

        return $this->jsonWithCsrf($this->outputData);
    }

    public function updateIncidenceStatusAjax(): ResponseInterface
    {
        $this->assertAjaxPost();

        $incidenceId = (int) $this->request->getPost('id');
        $status      = (string) $this->request->getPost('status');
        $notes       = $this->request->getPost('notes');

        if ($this->incidenceModel->updateIncidenceStatus($incidenceId, $status, $notes)) {
            $this->activityLogModel->logActivity(
                'update_incidence',
                'Actualizó estatus de incidencia ID: ' . $incidenceId . ' a: ' . $status
            );
            $this->setOutputSuccess('Estatus de incidencia actualizado.');
        } else {
            $this->setOutputError('Error al actualizar el estatus.');
        }

        return $this->jsonWithCsrf($this->outputData);
    }

    /**
     * El trabajador solicita permiso, vacaciones o incapacidad sobre su expediente.
     */
    public function requestMyIncidence(): ResponseInterface
    {
        $this->assertAjaxPost();

        $profile = $this->profileModel->where('user_id', (int) user_id())->first();
        if (! $profile) {
            $this->setOutputError('No tienes un expediente de trabajador vinculado.');
            return $this->jsonWithCsrf($this->outputData);
        }

        $type = (string) $this->request->getPost('incidence_type');
        if (! in_array($type, ['permiso', 'vacaciones', 'incapacidad'], true)) {
            $this->setOutputError('Solo puedes solicitar permiso, vacaciones o incapacidad.');
            return $this->jsonWithCsrf($this->outputData);
        }

        $date    = (string) $this->request->getPost('date');
        $endDate = (string) ($this->request->getPost('end_date') ?: $date);

        $newId = $this->incidenceModel->recordIncidence([
            'profile_id'     => (int) $profile->id,
            'incidence_type' => $type,
            'date'           => $date,
            'end_date'       => $endDate,
            'justified'      => 0,
            'notes'          => $this->request->getPost('notes'),
            'status'         => 'pendiente',
            'created_by'     => user_id(),
        ]);

        if (! $newId) {
            $this->setOutputError('No se pudo enviar la solicitud.', $this->incidenceModel->errors());
            return $this->jsonWithCsrf($this->outputData);
        }

        $this->storeIncidenceFiles((int) $newId);
        $this->activityLogModel->logActivity(
            'request_incidence',
            'Solicitó ' . $type . ' (perfil ' . $profile->id . ', ' . $date . ') ID ' . $newId
        );
        $this->setOutputSuccess('Solicitud enviada. Recursos Humanos la revisará.');

        return $this->jsonWithCsrf($this->outputData);
    }

    public function myIncidences(): ResponseInterface
    {
        if (! $this->request->isAJAX()) {
            throw PageNotFoundException::forPageNotFound();
        }

        $profile = $this->profileModel->where('user_id', (int) user_id())->first();
        if (! $profile) {
            $this->setOutputError('No tienes un expediente de trabajador vinculado.');
            return $this->jsonWithCsrf($this->outputData);
        }

        $rows = $this->incidenceModel
            ->where('profile_id', (int) $profile->id)
            ->orderBy('date', 'DESC')
            ->findAll(30);

        $this->setOutputSuccess('OK', $rows);

        return $this->jsonWithCsrf($this->outputData);
    }

    public function downloadIncidenceFile(int $fileId)
    {
        $file = (new \App\Models\HR\HrIncidenceFileModel())->find($fileId);
        if (! $file) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Adjunto no encontrado.');
        }

        $path = WRITEPATH . 'uploads/' . ltrim((string) $file->file_path, '/');
        if (! is_file($path)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('El archivo físico no existe.');
        }

        $action = $this->request->getGet('action') === 'view' ? 'inline' : 'attachment';
        $mime   = mime_content_type($path) ?: 'application/octet-stream';
        $name   = $file->original_name ?: basename($path);

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', $action . '; filename="' . str_replace('"', '', $name) . '"')
            ->setBody((string) file_get_contents($path));
    }

    private function storeIncidenceFiles(int $incidenceId): void
    {
        $files = $this->request->getFileMultiple('attachments')
            ?? $this->request->getFileMultiple('attachments[]')
            ?? [];
        $single = $this->request->getFile('attachments');
        if ($single && $single->isValid()) {
            $files[] = $single;
        }

        $fileModel = new \App\Models\HR\HrIncidenceFileModel();
        $dir       = WRITEPATH . 'uploads/hr/justifications/' . $incidenceId;
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        foreach ($files as $file) {
            if (! $file || ! $file->isValid() || $file->hasMoved()) {
                continue;
            }
            $ext = strtolower($file->getExtension());
            if (! in_array($ext, ['pdf', 'jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                continue;
            }
            $newName = $file->getRandomName();
            if ($file->move($dir, $newName)) {
                $fileModel->insert([
                    'incidence_id'  => $incidenceId,
                    'file_path'     => 'hr/justifications/' . $incidenceId . '/' . $newName,
                    'original_name' => $file->getClientName(),
                ]);
                $this->activityLogModel->logActivity(
                    'upload_incidence_file',
                    'Subió adjunto a incidencia ID ' . $incidenceId
                );
            }
        }
    }

    private function filesHtml(int $incidenceId): string
    {
        $files = (new \App\Models\HR\HrIncidenceFileModel())->where('incidence_id', $incidenceId)->findAll();
        if ($files === []) {
            return '';
        }
        $html = '<div class="small mt-1">';
        foreach ($files as $f) {
            $url = route_to('hr.incidences.file', $f->id) . '?action=view';
            $html .= '<a class="me-2" href="' . $url . '" target="_blank"><i class="fas fa-paperclip"></i> ' . esc($f->original_name ?: 'archivo') . '</a>';
        }

        return $html . '</div>';
    }

    private function listActiveWorkers(): array
    {
        return $this->profileModel
            ->select("hr_profiles.id, TRIM(CONCAT(COALESCE(NULLIF(hr_profiles.first_name,''), users.first_name, ''), ' ', COALESCE(NULLIF(hr_profiles.last_name,''), users.last_name, ''))) AS full_name, hr_employment_data.employee_number", false)
            ->join('users', 'users.id = hr_profiles.user_id', 'left')
            ->join('hr_employment_data', 'hr_employment_data.profile_id = hr_profiles.id', 'inner')
            ->where('hr_employment_data.status', 'active')
            ->orderBy('users.first_name', 'ASC')
            ->findAll();
    }
}
