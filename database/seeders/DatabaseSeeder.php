<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Roles y permisos siempre; datos de ejemplo para probar la aplicación.
     */
    public function run(): void
    {
        $this->call([
            RolesPermisosSeeder::class,
            DemoSeeder::class,
        ]);
    }
}
