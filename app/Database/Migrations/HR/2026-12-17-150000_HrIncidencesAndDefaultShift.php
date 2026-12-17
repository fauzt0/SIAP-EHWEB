<?php

declare(strict_types=1);

namespace App\Database\Migrations\HR;

use CodeIgniter\Database\Migration;

/**
 * Amplía incidencias (vacaciones, rango, vínculo) y turno oficina 10:00-19:00 L-V.
 */
class HrIncidencesAndDefaultShift extends Migration
{
    public function up(): void
    {
        $this->db->query(
            "ALTER TABLE hr_incidences
             MODIFY COLUMN incidence_type ENUM('falta','retardo','permiso','incapacidad','vacaciones') NOT NULL"
        );

        if (! $this->db->fieldExists('end_date', 'hr_incidences')) {
            $this->forge->addColumn('hr_incidences', [
                'end_date' => [
                    'type'    => 'DATE',
                    'null'    => true,
                    'after'   => 'date',
                    'comment' => 'Fin de periodo (permiso/vacaciones); si es nulo = un día',
                ],
            ]);
        }

        if (! $this->db->fieldExists('vacation_id', 'hr_incidences')) {
            $this->forge->addColumn('hr_incidences', [
                'vacation_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'end_date',
                ],
            ]);
        }

        if (! $this->db->fieldExists('created_by', 'hr_incidences')) {
            $this->forge->addColumn('hr_incidences', [
                'created_by' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'notes',
                ],
            ]);
        }

        $now = date('Y-m-d H:i:s');
        $existing = $this->db->table('hr_cat_shifts')
            ->where('start_time', '10:00:00')
            ->where('end_time', '19:00:00')
            ->where('work_days', '1,2,3,4,5')
            ->where('deleted_at', null)
            ->get()
            ->getRow();

        if (! $existing) {
            $this->db->table('hr_cat_shifts')->insert([
                'name'         => 'Oficina L-V 10:00-19:00',
                'start_time'   => '10:00:00',
                'end_time'     => '19:00:00',
                'grace_period' => 10,
                'work_days'    => '1,2,3,4,5',
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('created_by', 'hr_incidences')) {
            $this->forge->dropColumn('hr_incidences', 'created_by');
        }
        if ($this->db->fieldExists('vacation_id', 'hr_incidences')) {
            $this->forge->dropColumn('hr_incidences', 'vacation_id');
        }
        if ($this->db->fieldExists('end_date', 'hr_incidences')) {
            $this->forge->dropColumn('hr_incidences', 'end_date');
        }

        $this->db->query(
            "ALTER TABLE hr_incidences
             MODIFY COLUMN incidence_type ENUM('falta','retardo','permiso','incapacidad') NOT NULL"
        );
    }
}
