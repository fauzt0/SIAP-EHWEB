<?php

declare(strict_types=1);

namespace App\Database\Migrations\HR;

use CodeIgniter\Database\Migration;

/**
 * Tarjeta como medio de pago, serial de cheque y cuentas origen/destino.
 */
class AlterHrPayrollAndEmploymentPayment extends Migration
{
    public function up(): void
    {
        $this->db->query(
            "ALTER TABLE hr_employment_data
             MODIFY COLUMN payment_method ENUM('transferencia','efectivo','cheque','tarjeta')
             NOT NULL DEFAULT 'transferencia'"
        );

        if (! $this->db->fieldExists('origin_account', 'hr_employment_data')) {
            $this->forge->addColumn('hr_employment_data', [
                'origin_account' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 34,
                    'null'       => true,
                    'after'      => 'payment_method',
                    'comment'    => 'Cuenta origen de la empresa (transferencia/tarjeta)',
                ],
            ]);
        }

        $this->db->query(
            "ALTER TABLE hr_payroll_entries
             MODIFY COLUMN payment_method ENUM('bank_transfer','cash','check','card','other')
             NOT NULL DEFAULT 'bank_transfer'"
        );

        if (! $this->db->fieldExists('check_serial', 'hr_payroll_entries')) {
            $this->forge->addColumn('hr_payroll_entries', [
                'check_serial' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 40,
                    'null'       => true,
                    'after'      => 'payment_method',
                ],
                'origin_account' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 34,
                    'null'       => true,
                    'after'      => 'check_serial',
                ],
                'payment_account' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 34,
                    'null'       => true,
                    'after'      => 'origin_account',
                ],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('check_serial', 'hr_payroll_entries')) {
            $this->forge->dropColumn('hr_payroll_entries', ['check_serial', 'origin_account', 'payment_account']);
        }

        $this->db->query(
            "ALTER TABLE hr_payroll_entries
             MODIFY COLUMN payment_method ENUM('bank_transfer','cash','check','other')
             NOT NULL DEFAULT 'bank_transfer'"
        );

        if ($this->db->fieldExists('origin_account', 'hr_employment_data')) {
            $this->forge->dropColumn('hr_employment_data', 'origin_account');
        }

        $this->db->query(
            "ALTER TABLE hr_employment_data
             MODIFY COLUMN payment_method ENUM('transferencia','efectivo','cheque')
             NOT NULL DEFAULT 'transferencia'"
        );
    }
}
