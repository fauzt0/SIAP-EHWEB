<?php

namespace App\Database\Seeds\Usuarios;

use CodeIgniter\Database\Seeder;

/**
 * LEGADO: escribe en la tabla `usuario`, NO en Shield.
 * El login de /nat/login usa UserSeeder (emails superadmin@ / admin@).
 * No usar estas credenciales en el ERP actual.
 */
class UsuarioSeeder extends Seeder
{
    public function run()
    {
      $data = [        
        'nombre' => 'admin',
        'apellido_paterno' => 'admin',
        'apellido_materno' => 'admin',            
        'email' => 'soporte2@especialistashosting.com',
        'password' => password_hash('Prueba1', PASSWORD_DEFAULT),
        'telefono' => '1234567890',
        'estatus' => 'activo',
        'rol' => 'Administrador',
        'creado_en' => date('Y-m-d H:i:s'),          
      ];
      
      // Using Query Builder
      $this->db->table('usuario')->insert($data);
    }
}
