<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'view roles and permissions',
            'create librarian accounts',
            'view members',
            'manage books',
            'view catalogue',
            'borrow books',
            'view member profile',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $librarianRole = Role::firstOrCreate(['name' => 'Librarian', 'guard_name' => 'web']);
        $memberRole = Role::firstOrCreate(['name' => 'Member', 'guard_name' => 'web']);

        $adminRole->syncPermissions($permissions);
        $librarianRole->syncPermissions([
            'view members',
            'manage books',
            'view catalogue',
        ]);
        $memberRole->syncPermissions([
            'view catalogue',
            'borrow books',
            'view member profile',
        ]);

        $admin = User::firstOrCreate(
            ['email' => 'admin@library.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('Password123'),
            ]
        );

        if (! $admin->hasRole('Admin')) {
            $admin->assignRole('Admin');
        }
    }
}
