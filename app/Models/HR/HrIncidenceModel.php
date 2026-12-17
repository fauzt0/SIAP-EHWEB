<?php

namespace App\Models\HR;

use App\Libraries\AlertService;
use App\Traits\DataTableTrait;
use CodeIgniter\Model;

class HrIncidenceModel extends Model
{
    use DataTableTrait;

    public const TYPES = ['falta', 'retardo', 'permiso', 'incapacidad', 'vacaciones'];
    public const STATUSES = ['pendiente', 'aprobado', 'rechazado', 'aplicado'];

    protected $table            = 'hr_incidences';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'profile_id',
        'incidence_type',
        'date',
        'end_date',
        'vacation_id',
        'justified',
        'status',
        'notes',
        'created_by',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'profile_id'     => 'required|is_natural_no_zero',
        'incidence_type' => 'required|in_list[falta,retardo,permiso,incapacidad,vacaciones]',
        'date'           => 'required|valid_date[Y-m-d]',
        'end_date'       => 'permit_empty|valid_date[Y-m-d]',
        'status'         => 'permit_empty|in_list[pendiente,aprobado,rechazado,aplicado]',
        'notes'          => 'permit_empty',
    ];

    protected $datatableConfig = [
        'column_order' => [
            'hr_incidences.date',
            'worker_name',
            'hr_incidences.incidence_type',
            'hr_incidences.status',
            'hr_incidences.notes',
            null,
        ],
        'column_search' => [
            'hp.first_name',
            'hp.last_name',
            'users.first_name',
            'users.last_name',
            'hr_incidences.incidence_type',
            'hr_incidences.notes',
            'hr_incidences.status',
        ],
        'order' => ['hr_incidences.created_at' => 'DESC'],
    ];

    protected function _get_datatables_query($postData = [])
    {
        $this->builder()
            ->select("
                hr_incidences.*,
                TRIM(CONCAT(
                    COALESCE(NULLIF(hp.first_name, ''), users.first_name, ''),
                    ' ',
                    COALESCE(NULLIF(hp.last_name, ''), users.last_name, '')
                )) AS worker_name,
                hed.employee_number
            ", false)
            ->join('hr_profiles hp', 'hp.id = hr_incidences.profile_id', 'left')
            ->join('users', 'users.id = hp.user_id', 'left')
            ->join('hr_employment_data hed', 'hed.profile_id = hp.id', 'left');

        if (! empty($postData['filter_type'])) {
            $this->builder()->where('hr_incidences.incidence_type', $postData['filter_type']);
        }
        if (! empty($postData['filter_status'])) {
            $this->builder()->where('hr_incidences.status', $postData['filter_status']);
        }
        if (! empty($postData['filter_profile_id'])) {
            $this->builder()->where('hr_incidences.profile_id', (int) $postData['filter_profile_id']);
        }

        $this->_apply_datatables_filters($postData);
    }

    public function getPendingCount(): int
    {
        return $this->where('status', 'pendiente')->countAllResults();
    }

    public static function typeLabel(string $type): string
    {
        return [
            'falta'        => 'Falta',
            'retardo'      => 'Retardo',
            'permiso'      => 'Permiso',
            'incapacidad'  => 'Incapacidad',
            'vacaciones'   => 'Vacaciones',
        ][$type] ?? $type;
    }

    /**
     * Registra una incidencia, sincroniza vacaciones si aplica y notifica.
     *
     * @return int|false ID o false
     */
    public function recordIncidence(array $data): int|false
    {
        if (empty($data['end_date'])) {
            $data['end_date'] = $data['date'] ?? null;
        }
        if (empty($data['status'])) {
            $data['status'] = 'pendiente';
        }
        if (! $this->validate($data)) {
            return false;
        }

        $this->db->transStart();

        $this->insert($data);
        $incidenceId = (int) $this->getInsertID();

        if ($incidenceId > 0 && ($data['incidence_type'] ?? '') === 'vacaciones') {
            $vacationId = $this->syncVacationFromIncidence($data, null);
            if ($vacationId) {
                $this->update($incidenceId, ['vacation_id' => $vacationId]);
            }
        }

        $profile = (new HrProfileModel())->find($data['profile_id'] ?? 0);
        if ($profile && ! empty($profile->user_id) && $incidenceId > 0) {
            $label = self::typeLabel((string) ($data['incidence_type'] ?? ''));
            $this->notifyLinkedUser(
                (int) $profile->user_id,
                'Nueva incidencia: ' . $label,
                'Se registró un(a) ' . $label . ' para ' . ($data['date'] ?? '') . '.',
                'warning',
                'fa-exclamation-circle',
                $incidenceId
            );
        }

        cache()->delete('hr_dashboard_stats');
        $this->db->transComplete();

        return $this->db->transStatus() ? $incidenceId : false;
    }

    public function updateIncidenceStatus(int $incidenceId, string $status, ?string $notes): bool
    {
        if (! in_array($status, self::STATUSES, true)) {
            return false;
        }

        $incidence = $this->find($incidenceId);
        if (! $incidence) {
            return false;
        }

        $payload = ['status' => $status];
        if ($notes !== null && $notes !== '') {
            $payload['notes'] = $notes;
        }
        if (in_array($status, ['aprobado', 'aplicado'], true)) {
            $payload['justified'] = $status === 'aprobado' ? 1 : 0;
        }

        $this->skipValidation(true);
        $ok = (bool) $this->update($incidenceId, $payload);
        $this->skipValidation(false);

        if (! $ok) {
            return false;
        }

        if (! empty($incidence->vacation_id)) {
            $vacStatus = $status === 'aplicado' ? 'aprobado' : $status;
            if (in_array($vacStatus, ['pendiente', 'aprobado', 'rechazado'], true)) {
                $vac = new HrVacationModel();
                $vac->skipValidation(true);
                $vac->update((int) $incidence->vacation_id, ['status' => $vacStatus]);
            }
        }

        cache()->delete('hr_dashboard_stats');

        $profile = (new HrProfileModel())->find($incidence->profile_id);
        if ($profile && ! empty($profile->user_id)) {
            $this->notifyLinkedUser(
                (int) $profile->user_id,
                'Actualización de incidencia',
                'Tu incidencia del ' . $incidence->date . ' quedó: ' . $status . '.',
                'info',
                'fa-info-circle',
                $incidenceId
            );
        }

        return true;
    }

    private function syncVacationFromIncidence(array $data, ?int $existingId): ?int
    {
        $vacModel = new HrVacationModel();
        $start    = (string) ($data['date'] ?? '');
        $end      = (string) ($data['end_date'] ?? $start);
        $days     = $this->countBusinessDays($start, $end);
        $row      = [
            'profile_id' => (int) $data['profile_id'],
            'start_date' => $start,
            'end_date'   => $end,
            'total_days' => max(1, $days),
            'status'     => ($data['status'] ?? 'pendiente') === 'aplicado' ? 'aprobado' : ($data['status'] ?? 'pendiente'),
            'notes'      => $data['notes'] ?? 'Desde incidencias',
            'created_by' => $data['created_by'] ?? null,
        ];

        if ($existingId) {
            $vacModel->update($existingId, $row);

            return $existingId;
        }

        $vacModel->insert($row);

        return (int) $vacModel->getInsertID() ?: null;
    }

    private function countBusinessDays(string $startDate, string $endDate): int
    {
        try {
            $start = new \DateTime($startDate);
            $end   = new \DateTime($endDate);
            $end->modify('+1 day');
            $period = new \DatePeriod($start, new \DateInterval('P1D'), $end);
            $n      = 0;
            foreach ($period as $dt) {
                if ((int) $dt->format('N') < 6) {
                    $n++;
                }
            }

            return $n;
        } catch (\Exception) {
            return 1;
        }
    }

    private function notifyLinkedUser(
        int $userId,
        string $title,
        string $message,
        string $type,
        string $icon,
        int $incidenceId
    ): void {
        $alertService = new AlertService();
        $alertId      = $alertService->dispatch(
            title: $title,
            message: $message,
            type: $type,
            icon: $icon,
            targetUrl: '/nat/hr/incidences',
            requiredPermission: null,
            module: 'hr',
            referenceType: 'incidence',
            referenceId: $incidenceId
        );

        if ($alertId > 0) {
            $alertService->assignToUsers($alertId, [$userId]);
        }
    }
}
