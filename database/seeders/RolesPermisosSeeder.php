<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Roles y permisos básicos.
 *
 * El rol 2 («usuario») es el que reciben las cuentas creadas desde /create.
 */
class RolesPermisosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            ['rol_id' => 1, 'rol' => 'admin', 'descripcion' => 'Acceso completo'],
            ['rol_id' => 2, 'rol' => 'usuario', 'descripcion' => 'Consulta sus horarios'],
        ]);

        $ahora = now();
        foreach (['read', 'create', 'write', 'delete'] as $i => $permiso) {
            DB::table('permisos')->insert([
                'permiso_id' => $i + 1,
                'permisos' => $permiso,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ]);
        }

        // admin tiene todos los permisos (además pasa cualquier comprobación por su rol); usuario solo lee.
        foreach ([1, 2, 3, 4] as $permisoId) {
            DB::table('per_rol')->insert(['permiso_id' => $permisoId, 'rol_id' => 1]);
        }
        DB::table('per_rol')->insert(['permiso_id' => 1, 'rol_id' => 2]);
    }
}
