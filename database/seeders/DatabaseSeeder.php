<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Contraseña inicial aleatoria: se guarda en storage/app/private, nunca en el código.
        $clave = Str::password(14, symbols: false);
        User::create(['name' => 'Administrador', 'usuario' => 'admin', 'password' => $clave, 'rol' => 'admin']);
        $ruta = storage_path('app/private/credencial_inicial_admin.txt');
        @mkdir(dirname($ruta), 0775, true);
        file_put_contents($ruta, "Usuario: admin\nContraseña inicial: {$clave}\nCámbiela en «Mi cuenta» después del primer ingreso y borre este archivo.\n");
        $this->command?->info("Credencial inicial del administrador guardada en: {$ruta}");

        $this->call([InstrumentoSeeder::class, EvidenciasSeeder::class]);
    }
}
