<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Resetear cache de roles y permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos
        Permission::create(['name' => 'ver tareas']);
        Permission::create(['name' => 'crear tareas']);
        Permission::create(['name' => 'editar tareas']);
        Permission::create(['name' => 'eliminar tareas']);
        Permission::create(['name' => 'ver usuarios']);

        // Crear roles y asignar permisos
        $admin = Role::create(['name' => 'administrador']);
        $admin->givePermissionTo(Permission::all());

        $editor = Role::create(['name' => 'editor']);
        $editor->givePermissionTo(['ver tareas', 'crear tareas', 'editar tareas', 'eliminar tareas']);

        $usuario = Role::create(['name' => 'usuario']);
        $usuario->givePermissionTo(['ver tareas']);

        // Crear usuarios de prueba
        $adminUser = User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
        ]);
        $adminUser->assignRole('administrador');

        $editorUser = User::create([
            'name' => 'Editor',
            'email' => 'editor@test.com',
            'password' => bcrypt('password'),
        ]);
        $editorUser->assignRole('editor');

        $normalUser = User::create([
            'name' => 'Usuario',
            'email' => 'usuario@test.com',
            'password' => bcrypt('password'),
        ]);
        $normalUser->assignRole('usuario');
    }
}