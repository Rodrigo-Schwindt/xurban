<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@x-urban.com.ar')],
            [
                'name'     => 'Administrador',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'cambiar123')),
                'role'     => 'admin',
            ]
        );

        $this->call(XUrbanContenidoSeeder::class);
    }
}
