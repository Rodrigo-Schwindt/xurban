<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Mismo acceso para el admin y la zona privada (se puede cambiar con ACCESO_EMAIL / ACCESO_PASSWORD en el .env)
        $email = env('ACCESO_EMAIL', 'pablo@osole.com.ar');
        $password = env('ACCESO_PASSWORD', 'pablopablo');

        User::updateOrCreate(
            ['email' => $email],
            ['name' => 'Pablo', 'password' => Hash::make($password), 'role' => 'admin']
        );

        // El login de distribuidores acepta el email o el usuario
        Cliente::updateOrCreate(
            ['email' => $email],
            ['usuario' => 'pablo', 'nombre' => 'Pablo Osole', 'password' => Hash::make($password), 'activo' => true]
        );

        $this->call(XUrbanContenidoSeeder::class);
    }
}
