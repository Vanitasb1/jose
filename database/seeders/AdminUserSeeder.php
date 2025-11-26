<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Crear usuario administrador por defecto
        User::firstOrCreate(
            ['email' => 'admin@parqueo.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Crear algunos usuarios de prueba
        User::firstOrCreate(
            ['email' => 'usuario1@parqueo.com'],
            [
                'name' => 'Usuario Prueba 1',
                'password' => Hash::make('usuario123'),
                'role' => 'user',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'usuario2@parqueo.com'],
            [
                'name' => 'Usuario Prueba 2',
                'password' => Hash::make('usuario123'),
                'role' => 'user',
                'is_active' => true,
            ]
        );

        echo "\n✓ Usuarios creados exitosamente!\n";
        echo "  - Email: admin@parqueo.com (Contraseña: admin123)\n";
        echo "  - Email: usuario1@parqueo.com (Contraseña: usuario123)\n";
        echo "  - Email: usuario2@parqueo.com (Contraseña: usuario123)\n";
    }
}
