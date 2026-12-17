<?php

declare(strict_types=1);

namespace App\Models\HR;

use CodeIgniter\Model;

class HrAttendanceModel extends Model
{
    use \App\Traits\DataTableTrait;

    protected $table            = 'hr_attendance';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id',
        'hr_profile_id',
        'work_date',
        'check_in_at',
        'check_out_at',
        'source_in',
        'source_out',
        'notes',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'user_id'    => 'required|is_natural_no_zero',
        'work_date'  => 'required|valid_date',
        'check_in_at'=> 'required',
        'source_in'  => 'permit_empty|in_list[login,manual]',
        'source_out' => 'permit_empty|in_list[logout,manual]',
    ];

    protected $datatableConfig = [
        'column_order' => [
            'hr_attendance.work_date',
            'worker_name',
            'hr_attendance.check_in_at',
            'hr_attendance.check_out_at',
            'hr_attendance.source_in',
            null,
        ],
        'column_search' => [
            'users.first_name',
            'users.last_name',
            'users.username',
            'hp.first_name',
            'hp.last_name',
            'e.employee_number',
        ],
        'order' => ['hr_attendance.work_date' => 'DESC'],
    ];

    protected function _get_datatables_query($postData = [])
    {
        $this->builder()
            ->select("
                hr_attendance.*,
                TRIM(CONCAT(
                    COALESCE(NULLIF(hp.first_name, ''), users.first_name, ''),
                    ' ',
                    COALESCE(NULLIF(hp.last_name, ''), users.last_name, '')
                )) AS worker_name,
                users.username,
                e.employee_number,
                (
                    SELECT s.name
                    FROM hr_worker_schedules ws
                    JOIN hr_cat_shifts s ON s.id = ws.shift_id AND s.deleted_at IS NULL
                    WHERE ws.profile_id = hp.id AND ws.deleted_at IS NULL
                    ORDER BY ws.start_date DESC, ws.id DESC
                    LIMIT 1
                ) AS shift_name
            ", false)
            ->join('users', 'users.id = hr_attendance.user_id', 'left')
            ->join('hr_profiles hp', 'hp.id = hr_attendance.hr_profile_id', 'left')
            ->join('hr_employment_data e', 'e.profile_id = hp.id', 'left');

        if (! empty($postData['filter_user_id'])) {
            $this->builder()->where('hr_attendance.user_id', (int) $postData['filter_user_id']);
        }

        if (! empty($postData['filter_date_from'])) {
            $this->builder()->where('hr_attendance.work_date >=', $postData['filter_date_from']);
        }

        if (! empty($postData['filter_date_to'])) {
            $this->builder()->where('hr_attendance.work_date <=', $postData['filter_date_to']);
        }

        $this->_apply_datatables_filters($postData);
    }

    public function profileIdForUser(int $userId): ?int
    {
        $row = $this->db->table('hr_profiles')
            ->select('id')
            ->where('user_id', $userId)
            ->where('deleted_at', null)
            ->get()
            ->getRowArray();

        return $row ? (int) $row['id'] : null;
    }

    /**
     * Primer login del día: abre check-in. Logins posteriores el mismo día no duplican.
     *
     * @return array{inserted: bool, row: ?array}
     */
    public function checkInOnLogin(int $userId): array
    {
        if ($userId < 1 || ! $this->db->tableExists($this->table)) {
            return ['inserted' => false, 'row' => null];
        }

        $today = date('Y-m-d');
        $open  = $this->where('user_id', $userId)->where('work_date', $today)->first();

        if ($open) {
            return ['inserted' => false, 'row' => $open];
        }

        $id = $this->insert([
            'user_id'       => $userId,
            'hr_profile_id' => $this->profileIdForUser($userId),
            'work_date'     => $today,
            'check_in_at'   => date('Y-m-d H:i:s'),
            'source_in'     => 'login',
        ]);

        return ['inserted' => (bool) $id, 'row' => $id ? $this->find($id) : null];
    }

    /**
     * Cierra la jornada abierta de hoy (logout con check-out).
     */
    public function checkOutOnLogout(int $userId): bool
    {
        if ($userId < 1 || ! $this->db->tableExists($this->table)) {
            return false;
        }

        $today = date('Y-m-d');
        $row   = $this->where('user_id', $userId)
            ->where('work_date', $today)
            ->where('check_out_at', null)
            ->first();

        if (! $row) {
            return false;
        }

        return (bool) $this->update((int) $row['id'], [
            'check_out_at' => date('Y-m-d H:i:s'),
            'source_out'   => 'logout',
        ]);
    }

    public function todaysOpenForUser(int $userId): ?array
    {
        if ($userId < 1 || ! $this->db->tableExists($this->table)) {
            return null;
        }

        $row = $this->where('user_id', $userId)
            ->where('work_date', date('Y-m-d'))
            ->where('check_out_at', null)
            ->first();

        return $row ?: null;
    }

    /**
     * Usuarios con perfil RH o con registros de asistencia (filtro de listado).
     *
     * @return list<array{id:int,label:string}>
     */
    public function listUsersForFilter(): array
    {
        $rows = $this->db->table('users u')
            ->select("u.id, TRIM(CONCAT(COALESCE(u.first_name,''), ' ', COALESCE(u.last_name,''))) AS name, u.username")
            ->join('hr_profiles hp', 'hp.user_id = u.id AND hp.deleted_at IS NULL', 'inner')
            ->where('u.deleted_at', null)
            ->orderBy('name', 'ASC')
            ->get()
            ->getResultArray();

        $out = [];
        foreach ($rows as $row) {
            $label = trim((string) ($row['name'] ?? ''));
            $out[] = [
                'id'    => (int) $row['id'],
                'label' => $label !== '' ? $label : (string) ($row['username'] ?? ('#' . $row['id'])),
            ];
        }

        return $out;
    }
}
