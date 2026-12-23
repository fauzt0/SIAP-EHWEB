<?php

namespace App\Database\Migrations\Sales;

use CodeIgniter\Database\Migration;
use RuntimeException;

/**
 * Permite renglones de pedido/servicio sin producto de catálogo.
 *
 * Rollback: restaura `INT(11) UNSIGNED NOT NULL` (estado original de
 * `SalesAndBilling`) solo si no hay NULLs. Si hay filas sin `product_id`,
 * no se puede revertir sin perder o reescribir datos: lanza RuntimeException.
 * Alternativa: asignar un `product_id` válido o eliminar esas filas y volver
 * a ejecutar `php spark migrate:rollback`.
 */
class AllowNullableSalesProductIds extends Migration
{
    public function up(): void
    {
        $this->modifyProductId('sales_order_items', true);
        $this->modifyProductId('customer_services', true);
    }

    public function down(): void
    {
        $this->revertProductIdNotNull('sales_order_items');
        $this->revertProductIdNotNull('customer_services');
    }

    private function modifyProductId(string $table, bool $nullable): void
    {
        if (! $this->db->tableExists($table) || ! $this->db->fieldExists('product_id', $table)) {
            return;
        }

        $nullSql = $nullable ? 'NULL' : 'NOT NULL';
        $this->db->query(
            'ALTER TABLE `' . $table . '` MODIFY COLUMN `product_id` INT(11) UNSIGNED ' . $nullSql
        );
    }

    private function revertProductIdNotNull(string $table): void
    {
        if (! $this->db->tableExists($table) || ! $this->db->fieldExists('product_id', $table)) {
            return;
        }

        $nulls = $this->db->table($table)->where('product_id', null)->countAllResults();
        if ($nulls > 0) {
            throw new RuntimeException(
                "No se puede revertir {$table}.product_id a NOT NULL: hay {$nulls} fila(s) sin producto de catálogo. "
                . 'Asigna un product_id válido o elimina esas filas antes del rollback. '
                . 'Dejar la columna NULL no pierde datos; forzar NOT NULL sí los perdería o fallaría el ALTER.'
            );
        }

        $this->modifyProductId($table, false);
    }
}
