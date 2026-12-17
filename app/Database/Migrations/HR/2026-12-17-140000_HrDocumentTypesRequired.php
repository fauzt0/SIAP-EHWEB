<?php

declare(strict_types=1);

namespace App\Database\Migrations\HR;

use CodeIgniter\Database\Migration;

/**
 * Marca tipos de expediente como requeridos y completa el catálogo legal básico.
 */
class HrDocumentTypesRequired extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('is_required', 'hr_cat_document_types')) {
            $this->forge->addColumn('hr_cat_document_types', [
                'is_required' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'unsigned'   => true,
                    'default'    => 1,
                    'null'       => false,
                    'after'      => 'description',
                    'comment'    => '1 = obligatorio en expediente; dispara alerta si falta',
                ],
            ]);
        }

        $now  = date('Y-m-d H:i:s');
        $rows = [
            ['name' => 'Identificación Oficial', 'description' => 'INE, Pasaporte o Cédula Profesional.', 'is_required' => 1],
            ['name' => 'INE', 'description' => 'Credencial para votar vigente (frente y reverso).', 'is_required' => 1],
            ['name' => 'CURP', 'description' => 'Clave Única de Registro de Población.', 'is_required' => 1],
            ['name' => 'RFC', 'description' => 'Cédula de Identificación Fiscal / CSF.', 'is_required' => 1],
            ['name' => 'NSS', 'description' => 'Número de Seguridad Social.', 'is_required' => 1],
            ['name' => 'Acta de Nacimiento', 'description' => 'Acta de nacimiento (formato reciente).', 'is_required' => 1],
            ['name' => 'Comprobante de Domicilio', 'description' => 'Luz, agua, teléfono o predial (máx. 3 meses).', 'is_required' => 1],
            ['name' => 'Contrato Firmado', 'description' => 'Copia del contrato laboral vigente.', 'is_required' => 1],
        ];

        foreach ($rows as $row) {
            $existing = $this->db->table('hr_cat_document_types')
                ->where('name', $row['name'])
                ->get()
                ->getRow();

            if ($existing) {
                $this->db->table('hr_cat_document_types')->where('id', $existing->id)->update([
                    'description' => $row['description'],
                    'is_required' => $row['is_required'],
                    'updated_at'  => $now,
                ]);
                continue;
            }

            $this->db->table('hr_cat_document_types')->insert([
                'name'        => $row['name'],
                'description' => $row['description'],
                'is_required' => $row['is_required'],
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('is_required', 'hr_cat_document_types')) {
            $this->forge->dropColumn('hr_cat_document_types', 'is_required');
        }
    }
}
