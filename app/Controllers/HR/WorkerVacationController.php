<?php

namespace App\Controllers\HR;

use CodeIgniter\HTTP\ResponseInterface;
use App\Models\HR\HrVacationModel;

class WorkerVacationController extends BaseHrController
{
    protected $vacationModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->vacationModel = new HrVacationModel();
    }

    /**
     * Calcula los días de vacaciones: Totales ganados, Disponibles (sin caducar) y Caducados.
     * Aplica la regla LFT: Caducan 18 meses después del aniversario (6 meses para darlas + 1 año para reclamar).
     */
    private function calculateVacationBalance(string $hiringDate, int $totalTaken): array
    {
        $hiring = new \DateTime($hiringDate);
        $now    = new \DateTime();
        
        if ($hiring > $now) return ['entitled' => 0, 'available' => 0, 'expired' => 0];

        $seniorityYears = $hiring->diff($now)->y;
        $expiredDays    = 0;
        $totalEarned    = 0;
        $remainingTaken = $totalTaken;

        // Recorremos cada año desde el primero hasta el actual
        for ($year = 1; $year <= $seniorityYears; $year++) {
            $daysInThisYear = $this->getLftVacationDays($year);
            $totalEarned += $daysInThisYear;

            // Fecha de aniversario de este año específico
            $anniversaryDate = (clone $hiring)->modify("+$year year");
            // Fecha de caducidad: 18 meses después del aniversario
            $expirationDate = (clone $anniversaryDate)->modify("+18 months");

            if ($now > $expirationDate) {
                // El periodo ya caducó legalmente
                // Primero usamos los días ya tomados para "cubrir" este periodo viejo
                if ($remainingTaken >= $daysInThisYear) {
                    $remainingTaken -= $daysInThisYear;
                } else {
                    // Si no se tomaron todos los días de este año, la diferencia se pierde
                    $expiredInYear = $daysInThisYear - $remainingTaken;
                    $expiredDays += $expiredInYear;
                    $remainingTaken = 0;
                }
            }
        }

        // El balance disponible es: Total ganado - Días tomados - Días caducados
        $available = max(0, $totalEarned - $totalTaken - $expiredDays);

        return [
            'entitled'  => $totalEarned,
            'available' => (int)$available,
            'expired'   => (int)$expiredDays
        ];
    }


    /**
     * Devuelve los datos de vacaciones de un perfil
     */
    public function getVacations(int $profileId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Petición denegada.']);
        }

        $employment = $this->employmentModel->where('profile_id', $profileId)->first();
        if (!$employment || empty($employment->hiring_date)) {
            $this->setOutputError('Fecha de contratación no encontrada.');
            return $this->response->setJSON($this->outputData);
        }

        $totalTaken    = $this->vacationModel->getTotalDaysTaken($profileId);
        $balance       = $this->calculateVacationBalance($employment->hiring_date, $totalTaken);

        $history = $this->vacationModel->where('profile_id', $profileId)->orderBy('start_date', 'DESC')->findAll();

        $data = [
            'total_entitled' => $balance['entitled'],
            'total_taken'    => $totalTaken,
            'available'      => $balance['available'],
            'expired'        => $balance['expired'],
            'history'        => $history,
            'hiring_date'    => $employment->hiring_date
        ];

        $this->setOutputSuccess('Datos obtenidos.', $data);

        return $this->response->setJSON($this->outputData);
    }

    /**
     * RH registra o asigna vacaciones a un perfil.
     */
    public function addVacationAjax()
    {
        $this->assertAjaxPost();

        $assignApproved = $this->request->getPost('assign_approved') === '1'
            && auth()->user()?->can('hr.edit');

        return $this->persistVacationPeriod(
            (int) $this->request->getPost('profile_id'),
            (string) $this->request->getPost('start_date'),
            (string) $this->request->getPost('end_date'),
            (string) ($this->request->getPost('notes') ?? ''),
            $assignApproved
        );
    }

    /**
     * El trabajador en sesión solicita vacaciones sobre su propio perfil.
     */
    public function requestMyVacation()
    {
        $this->assertAjaxPost();

        $profile = $this->profileModel->where('user_id', (int) user_id())->first();
        if (! $profile) {
            $this->setOutputError('No tienes un expediente de trabajador vinculado.');
            return $this->jsonWithCsrf($this->outputData);
        }

        return $this->persistVacationPeriod(
            (int) $profile->id,
            (string) $this->request->getPost('start_date'),
            (string) $this->request->getPost('end_date'),
            (string) ($this->request->getPost('notes') ?? ''),
            false
        );
    }

    /**
     * Balance e historial del trabajador en sesión.
     */
    public function myVacations()
    {
        if (! $this->request->isAJAX()) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $profile = $this->profileModel->where('user_id', (int) user_id())->first();
        if (! $profile) {
            $this->setOutputError('No tienes un expediente de trabajador vinculado.');
            return $this->jsonWithCsrf($this->outputData);
        }

        return $this->getVacations((int) $profile->id);
    }

    private function persistVacationPeriod(
        int $profileId,
        string $startDate,
        string $endDate,
        string $notes,
        bool $assignApproved
    ) {
        if ($profileId <= 0 || $startDate === '' || $endDate === '') {
            $this->setOutputError('Datos incompletos.');
            return $this->jsonWithCsrf($this->outputData);
        }

        $totalDays = $this->calculateBusinessDays($startDate, $endDate);
        if ($totalDays <= 0) {
            $this->setOutputError('El rango seleccionado no contiene días laborables válidos.');
            return $this->jsonWithCsrf($this->outputData);
        }

        $employment = $this->employmentModel->where('profile_id', $profileId)->first();
        if ($employment && ! empty($employment->hiring_date)) {
            $taken   = $this->vacationModel->getTotalDaysTaken($profileId);
            $balance = $this->calculateVacationBalance($employment->hiring_date, $taken);
            if ($totalDays > (int) $balance['available']) {
                $this->setOutputError(
                    'Los días solicitados (' . $totalDays . ') superan el saldo disponible (' . $balance['available'] . ').'
                );
                return $this->jsonWithCsrf($this->outputData);
            }
        }

        if ($this->findOverlap($profileId, $startDate, $endDate)) {
            $this->setOutputError('Ya existe un periodo de vacaciones que se cruza con esas fechas.');
            return $this->jsonWithCsrf($this->outputData);
        }

        $status = $assignApproved ? 'aprobado' : 'pendiente';
        $data   = [
            'profile_id' => $profileId,
            'start_date' => $startDate,
            'end_date'   => $endDate,
            'total_days' => $totalDays,
            'status'     => $status,
            'notes'      => $notes !== '' ? $notes : null,
            'created_by' => user_id(),
        ];

        if (! $this->vacationModel->insert($data)) {
            $this->setOutputError('Error al registrar las vacaciones.', $this->vacationModel->errors());
            return $this->jsonWithCsrf($this->outputData);
        }

        $newId = (int) $this->vacationModel->getInsertID();
        cache()->delete('hr_dashboard_stats');
        $this->activityLogModel->logActivity(
            $assignApproved ? 'assign_vacation' : 'create_vacation',
            sprintf(
                '%s vacaciones ID %d al perfil %d (%s al %s, %d días, %s)',
                $assignApproved ? 'Asignó' : 'Registró',
                $newId,
                $profileId,
                $startDate,
                $endDate,
                $totalDays,
                $status
            )
        );
        $this->setOutputSuccess(
            $assignApproved
                ? 'Vacaciones asignadas y aprobadas.'
                : 'Solicitud de vacaciones registrada. Pendiente de aprobación.'
        );

        return $this->jsonWithCsrf($this->outputData);
    }

    /**
     * Devuelve todas las solicitudes de vacaciones para el modal global
     */
    public function getGlobalVacations()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Petición denegada.']);
        }

        // Obtener todas las vacaciones haciendo JOIN con el perfil para sacar el nombre
        $builder = $this->vacationModel->builder();
        $builder->select('
            hr_vacations.*, 
            COALESCE(users.first_name, hr_profiles.first_name) AS first_name, 
            COALESCE(users.last_name, hr_profiles.last_name) AS last_name, 
            hr_employment_data.employee_number
        ');
        $builder->join('hr_profiles', 'hr_profiles.id = hr_vacations.profile_id', 'left');
        $builder->join('users', 'users.id = hr_profiles.user_id', 'left');
        $builder->join('hr_employment_data', 'hr_employment_data.profile_id = hr_vacations.profile_id', 'left');
        $builder->orderBy('hr_vacations.created_at', 'DESC');
        
        $vacations = $builder->get()->getResult();

        $this->setOutputSuccess('Datos globales obtenidos.', $vacations);
        return $this->response->setJSON($this->outputData);
    }

    /**
     * Cambia el estado de una solicitud (Aprobar/Rechazar)
     */
    public function updateStatusAjax(int $id)
    {
        if (!$this->request->isAJAX() || !$this->request->is('post')) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Petición denegada.']);
        }

        $status = $this->request->getPost('status');
        if (!in_array($status, ['pendiente', 'aprobado', 'rechazado'])) {
            $this->setOutputError('Estado inválido.');
            return $this->response->setJSON($this->outputData);
        }

        $vacation = $this->vacationModel->find($id);
        if (! $vacation) {
            $this->setOutputError('Registro no encontrado.');
            return $this->jsonWithCsrf($this->outputData);
        }

        $this->vacationModel->skipValidation(true);
        $updated = $this->vacationModel->update($id, ['status' => $status, 'updated_by' => user_id()]);
        $this->vacationModel->skipValidation(false);

        if ($updated) {
            cache()->delete('hr_dashboard_stats');
            $this->activityLogModel->logActivity(
                'update_vacation',
                sprintf(
                    'Actualizó vacaciones ID %d (perfil %d) a estado %s',
                    $id,
                    (int) $vacation->profile_id,
                    $status
                )
            );
            $this->setOutputSuccess('Estado actualizado correctamente.');
        } else {
            $this->setOutputError('Error al actualizar el estado.');
        }

        return $this->jsonWithCsrf($this->outputData);
    }

    /**
     * Elimina un registro de vacaciones (Solo Administrador y si no ha comenzado)
     */
    public function deleteAjax(int $id)
    {
        if (!$this->request->isAJAX() || !$this->request->is('post')) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Petición denegada.']);
        }

        $vacation = $this->vacationModel->find($id);
        if (!$vacation) {
            $this->setOutputError('Registro no encontrado.');
            return $this->response->setJSON($this->outputData);
        }

        $now = new \DateTime();
        $startDate = new \DateTime($vacation->start_date);
        
        // No permitir eliminar si ya comenzó o es hoy
        if ($now >= $startDate->setTime(0,0,0)) {
            $this->setOutputError('No se puede eliminar una vacación que ya ha comenzado o está en curso.');
            return $this->response->setJSON($this->outputData);
        }

        if ($this->vacationModel->delete($id)) {
            cache()->delete('hr_dashboard_stats');
            $this->activityLogModel->logActivity(
                'delete_vacation',
                sprintf(
                    'Eliminó vacaciones ID %d (perfil %d, %s al %s)',
                    $id,
                    (int) $vacation->profile_id,
                    $vacation->start_date,
                    $vacation->end_date
                )
            );
            $this->setOutputSuccess('Registro eliminado correctamente. Los días han sido devueltos al balance del trabajador.');
        } else {
            $this->setOutputError('Error al eliminar el registro.');
        }

        return $this->jsonWithCsrf($this->outputData);
    }

    private function findOverlap(int $profileId, string $startDate, string $endDate, ?int $exceptId = null): ?object
    {
        $builder = $this->vacationModel
            ->where('profile_id', $profileId)
            ->whereIn('status', ['pendiente', 'aprobado'])
            ->where('start_date <=', $endDate)
            ->where('end_date >=', $startDate);

        if ($exceptId) {
            $builder->where('id !=', $exceptId);
        }

        return $builder->first();
    }
}
