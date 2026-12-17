<?php

declare(strict_types=1);

namespace App\Database\Migrations\HR;

use CodeIgniter\Database\Migration;

/**
 * Adjuntos de incidencias, modo de asistencia en matriz y metadatos de check.
 */
class HrClockAndIncidenceFiles extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('org_company_profile')
            && ! $this->db->fieldExists('attendance_mode', 'org_company_profile')
        ) {
            $this->forge->addColumn('org_company_profile', [
                'attendance_mode' => [
                    'type'       => 'ENUM',
                    'constraint' => ['manual', 'login'],
                    'default'    => 'manual',
                    'null'       => false,
                    'after'      => 'website_url',
                    'comment'    => 'manual = reloj; login = check-in al primer inicio de sesión',
                ],
            ]);
        }

        $meta = [
            'ip_in' => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'ip_out' => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'user_agent_in' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'user_agent_out' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'device_label' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'timezone' => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'lat_in' => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
            'lng_in' => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
            'lat_out' => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
            'lng_out' => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
        ];
        foreach ($meta as $col => $def) {
            if (! $this->db->fieldExists($col, 'hr_attendance')) {
                $this->forge->addColumn('hr_attendance', [$col => $def]);
            }
        }

        if (! $this->db->tableExists('hr_incidence_files')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'incidence_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'file_path' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'original_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
                'deleted_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('incidence_id');
            $this->forge->addForeignKey('incidence_id', 'hr_incidences', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('hr_incidence_files', true);
        }
    }

    public function down(): void
    {
        if ($this->db->tableExists('hr_incidence_files')) {
            $this->forge->dropTable('hr_incidence_files', true);
        }
        foreach (['ip_in', 'ip_out', 'user_agent_in', 'user_agent_out', 'device_label', 'timezone', 'lat_in', 'lng_in', 'lat_out', 'lng_out'] as $col) {
            if ($this->db->fieldExists($col, 'hr_attendance')) {
                $this->forge->dropColumn('hr_attendance', $col);
            }
        }
        if ($this->db->fieldExists('attendance_mode', 'org_company_profile')) {
            $this->forge->dropColumn('org_company_profile', 'attendance_mode');
        }
    }
}
