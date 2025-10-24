<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos para Participantes
        $participantesPermissions = [
            'participantes.view',
            'participantes.create',
            'participantes.edit',
            'participantes.delete',
            'participantes.import',
            'participantes.export',
        ];

        foreach ($participantesPermissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Crear roles y asignar permisos

        // Rol: Admin - Acceso total
        $adminRole = Role::create(['name' => 'Admin']);
        $adminRole->givePermissionTo(Permission::all());

        // Rol: Investigador - Gestión de investigaciones y visualización de datos
        $investigadorRole = Role::create(['name' => 'Investigador']);
        $investigadorRole->givePermissionTo([
            'participantes.view',
            'participantes.export',
        ]);

        // Rol: Data-entry - Carga y corrección de datos
        $dataEntryRole = Role::create(['name' => 'Data-entry']);
        $dataEntryRole->givePermissionTo([
            'participantes.view',
            'participantes.create',
            'participantes.edit',
            'participantes.import',
            'participantes.export',
        ]);

        $this->command->info('Roles y permisos creados correctamente.');
    }
}
