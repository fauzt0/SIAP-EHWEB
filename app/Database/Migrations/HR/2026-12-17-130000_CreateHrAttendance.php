<?php

declare(strict_types=1);

namespace App\Database\Migrations\HR;

use CodeIgniter\Database\Migration;

/**
 * Asistencia por login/logout (base para un reloj checador posterior).
 * Una fila por usuario y día laboral.
 */
class CreateHrAttendance extends Migration
{
    public function up(): void
    {
        $this->db->disableForeignKeyChecks();

        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'hr_profile_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'work_date' => [
                'type' => 'DATE',
            ],
            'check_in_at' => [
                'type' => 'DATETIME',
            ],
            'check_out_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'source_in' => [
                'type'       => 'ENUM',
                'constraint' => ['login', 'manual'],
                'default'    => 'login',
            ],
            'source_out' => [
                'type'       => 'ENUM',
                'constraint' => ['logout', 'manual'],
                'null'       => true,
            ],
            'notes' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addKey('hr_profile_id');
        $this->forge->addKey('work_date');
        $this->forge->addUniqueKey(['user_id', 'work_date']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('hr_profile_id', 'hr_profiles', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('hr_attendance', true);

        $this->db->enableForeignKeyChecks();
    }

    public function down(): void
    {
        $this->db->disableForeignKeyChecks();
        $this->forge->dropTable('hr_attendance', true);
        $this->db->enableForeignKeyChecks();
    }
}
