<?php

declare(strict_types=1);

namespace App\Database\Seeds\HR;

use CodeIgniter\Database\Seeder;

/**
 * Asigna el turno oficina 10:00-19:00 L-V a trabajadores activos sin horario.
 */
class HrDefaultScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $shift = $this->db->table('hr_cat_shifts')
            ->where('start_time', '10:00:00')
            ->where('end_time', '19:00:00')
            ->where('work_days', '1,2,3,4,5')
            ->where('deleted_at', null)
            ->get()
            ->getRow();

        if (! $shift) {
            echo "HrDefaultScheduleSeeder: no existe el turno 10:00-19:00. Ejecute php spark migrate.\n";

            return;
        }

        $shiftId = (int) $shift->id;
        $today   = date('Y-m-d');
        $now     = date('Y-m-d H:i:s');

        $workers = $this->db->query(
            "SELECT hed.profile_id, hed.hiring_date
             FROM hr_employment_data hed
             INNER JOIN hr_profiles hp ON hp.id = hed.profile_id AND hp.deleted_at IS NULL
             LEFT JOIN hr_worker_schedules ws
                ON ws.profile_id = hed.profile_id AND ws.deleted_at IS NULL
             WHERE hed.deleted_at IS NULL
               AND hed.status = 'active'
               AND ws.id IS NULL"
        )->getResult();

        $batch = [];
        foreach ($workers as $w) {
            $batch[] = [
                'profile_id' => (int) $w->profile_id,
                'shift_id'   => $shiftId,
                'start_date' => $w->hiring_date ?: $today,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($batch === []) {
            echo "HrDefaultScheduleSeeder: todos los activos ya tienen horario.\n";

            return;
        }

        $this->db->table('hr_worker_schedules')->insertBatch($batch);
        echo 'HrDefaultScheduleSeeder: asignó turno 10-19 a ' . count($batch) . " trabajador(es).\n";
    }
}
