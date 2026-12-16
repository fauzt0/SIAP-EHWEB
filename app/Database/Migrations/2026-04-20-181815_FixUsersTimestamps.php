<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Placeholder histórico: `up()` no altera el esquema.
 * Shield (CodeIgniter\\Shield) es quien crea y mantiene `users.created_at`
 * y `users.updated_at`. El archivo se conserva para no romper el historial
 * en la tabla `migrations`.
 *
 * Rollback: reversible sin pérdida de datos porque no hay DDL que deshacer.
 * Alternativa si se quiere retirar el archivo: borrar la fila correspondiente
 * en `migrations` (namespace App, clase FixUsersTimestamps) y no ejecutar
 * `migrate:rollback` de este batch en un entorno con datos.
 */
class FixUsersTimestamps extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('users')) {
            return;
        }

        foreach (['created_at', 'updated_at'] as $column) {
            if (! $this->db->fieldExists($column, 'users')) {
                log_message(
                    'info',
                    'FixUsersTimestamps::up — {col} no existe; Shield gestiona timestamps de users.',
                    ['col' => $column]
                );
            }
        }
    }

    public function down()
    {
        if (! $this->db->tableExists('users')) {
            return;
        }

        foreach (['created_at', 'updated_at'] as $column) {
            if ($this->db->fieldExists($column, 'users')) {
                log_message(
                    'info',
                    'FixUsersTimestamps::down — no se toca users.{col}; Shield es dueño del esquema.',
                    ['col' => $column]
                );
            }
        }
    }
}
