<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos
        $permissions = [
            // Habitaciones
            'view_rooms',
            'create_rooms',
            'edit_rooms',
            'delete_rooms',
            
            // Reservas
            'view_bookings',
            'create_bookings',
            'edit_bookings',
            'delete_bookings',
            'approve_bookings',
            
            // Usuarios
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            
            // Roles y Permisos
            'view_roles',
            'create_roles',
            'edit_roles',
            'delete_roles',
            'assign_roles',
            
            // Reportes
            'view_reports',
            'export_reports',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Crear roles y asignar permisos

        // Rol: Super Admin - Todos los permisos
        $superAdmin = Role::create(['name' => 'super-admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // Rol: Admin - Gestión completa excepto roles
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo([
            'view_rooms', 'create_rooms', 'edit_rooms', 'delete_rooms',
            'view_bookings', 'create_bookings', 'edit_bookings', 'delete_bookings', 'approve_bookings',
            'view_users', 'create_users', 'edit_users',
            'view_reports', 'export_reports',
        ]);

        // Rol: Recepcionista - Gestión de reservas
        $receptionist = Role::create(['name' => 'recepcionista']);
        $receptionist->givePermissionTo([
            'view_rooms',
            'view_bookings', 'create_bookings', 'edit_bookings',
            'view_users',
        ]);

        // Rol: Limpieza - Ver habitaciones
        $cleaning = Role::create(['name' => 'limpieza']);
        $cleaning->givePermissionTo([
            'view_rooms',
            'view_bookings',
        ]);

        // Rol: Huésped - Ver sus reservas
        $guest = Role::create(['name' => 'huesped']);
        $guest->givePermissionTo([
            'view_rooms',
            'view_bookings',
        ]);

        // Crear usuario Super Admin
        $superAdminUser = User::create([
            'name' => 'Super Administrador',
            'email' => 'superadmin@alojamiento.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $superAdminUser->assignRole('super-admin');

        // Crear usuario Admin
        $adminUser = User::create([
            'name' => 'Administrador',
            'email' => 'admin@alojamiento.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $adminUser->assignRole('admin');

        // Crear usuario Recepcionista
        $receptionistUser = User::create([
            'name' => 'Recepcionista',
            'email' => 'recepcion@alojamiento.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $receptionistUser->assignRole('recepcionista');

        $this->command->info('Roles y permisos creados exitosamente!');
        $this->command->info('Usuarios creados:');
        $this->command->info('  - superadmin@alojamiento.com / password123 (Super Admin)');
        $this->command->info('  - admin@alojamiento.com / password123 (Admin)');
        $this->command->info('  - recepcion@alojamiento.com / password123 (Recepcionista)');
    }
}
