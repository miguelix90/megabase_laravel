<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuario Admin
        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@megabase.test',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('Admin');

        // Crear usuario Investigador
        $investigador = User::create([
            'name' => 'Investigador Test',
            'email' => 'investigador@megabase.test',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $investigador->assignRole('Investigador');

        // Crear usuario Data-entry
        $dataEntry = User::create([
            'name' => 'Data Entry Test',
            'email' => 'dataentry@megabase.test',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $dataEntry->assignRole('Data-entry');

        $this->command->info('Usuarios de prueba creados correctamente.');
    }
}
