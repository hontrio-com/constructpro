<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view employees', 'create employees', 'edit employees', 'delete employees',
            'view timesheets', 'create timesheets', 'edit timesheets', 'approve timesheets', 'lock timesheets',
            'view documents', 'create documents', 'delete documents',
            'view leaves', 'create leaves', 'approve leaves',
            'view sites', 'create sites', 'edit sites', 'delete sites',
            'view reports', 'export reports',
            'manage settings', 'manage users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->givePermissionTo(Permission::all());

        $hr = Role::firstOrCreate(['name' => 'hr', 'guard_name' => 'web']);
        $hr->givePermissionTo([
            'view employees', 'create employees', 'edit employees',
            'view timesheets', 'create timesheets', 'edit timesheets', 'approve timesheets', 'lock timesheets',
            'view documents', 'create documents',
            'view leaves', 'create leaves', 'approve leaves',
            'view sites', 'view reports', 'export reports',
        ]);

        $sef = Role::firstOrCreate(['name' => 'sef_santier', 'guard_name' => 'web']);
        $sef->givePermissionTo([
            'view employees',
            'view timesheets', 'create timesheets', 'edit timesheets',
            'view documents',
            'view leaves',
            'view sites',
        ]);

        $angajat = Role::firstOrCreate(['name' => 'angajat', 'guard_name' => 'web']);
        $angajat->givePermissionTo([
            'view timesheets',
            'view documents',
            'view leaves', 'create leaves',
        ]);
    }
}