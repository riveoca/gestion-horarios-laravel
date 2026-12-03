<?php

namespace Database\Seeders;

use App\Http\Controllers\HorarioController;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Datos de ejemplo para probar la aplicación: un administrador, dos usuarios,
 * sus horarios del mes actual en días hábiles y un festivo agregado a mano.
 *
 * Acceso: usuario «admin», clave «admin123».
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $ahora = now();
        $usuarios = [
            ['usuario' => 'admin', 'clave' => 'admin123', 'nombre' => 'Administrador', 'cedula' => '1000000001', 'rol' => 1],
            ['usuario' => 'ana.gomez', 'clave' => 'ana123', 'nombre' => 'Ana Gómez', 'cedula' => '1000000002', 'rol' => 2],
            ['usuario' => 'carlos.ruiz', 'clave' => 'carlos123', 'nombre' => 'Carlos Ruiz', 'cedula' => '1000000003', 'rol' => 2],
        ];

        $ids = [];
        foreach ($usuarios as $u) {
            $id = DB::table('registro')->insertGetId([
                'usuario' => $u['usuario'],
                'clave' => $u['clave'],
                'nombre' => $u['nombre'],
                'cedula' => $u['cedula'],
                'state' => true,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ]);
            DB::table('rol_usu')->insert(['usuario_id' => $id, 'rol_id' => $u['rol']]);
            $ids[] = $id;
        }

        $inicio = Carbon::now()->startOfMonth();
        $fin = Carbon::now()->endOfMonth();
        // Mismos festivos colombianos que usa la app al crear horarios.
        $festivos = (fn ($anio) => $this->obtenerFestivosColombia($anio))
            ->call(app(HorarioController::class), $inicio->year);
        $turnos = [['07:00', '15:00', 'Turno mañana'], ['14:00', '22:00', 'Turno tarde']];

        for ($dia = $inicio->copy(); $dia->lte($fin); $dia->addDay()) {
            if ($dia->isWeekend() || in_array($dia->toDateString(), $festivos)) {
                continue;
            }
            foreach (array_slice($ids, 1) as $n => $usuarioId) {
                [$desde, $hasta, $descripcion] = $turnos[($n + $dia->weekOfYear) % 2];
                DB::table('horarios')->insert([
                    'usuario_id' => $usuarioId,
                    'fecha' => $dia->toDateString(),
                    'hora_inicio' => $desde,
                    'hora_fin' => $hasta,
                    'descripcion' => $descripcion,
                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ]);
            }
        }

        DB::table('festivos')->insert([
            'dia' => 24,
            'mes' => 12,
            'descripcion' => 'Cierre de fin de año',
            'created_at' => $ahora,
            'updated_at' => $ahora,
        ]);
    }
}
