<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'manage heroes',
            'manage items', 
            'manage arcanas',
            'manage builds',
            'manage tierlists',
            'manage patch_notes',
            'manage users',
            'approve builds',
            'like builds',
            'comment builds',
            'vote tierlist',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles
        $adminRole = Role::create(['name' => 'admin']);
        $editorRole = Role::create(['name' => 'editor']);
        $userRole = Role::create(['name' => 'user']);

        // Assign permissions to roles
        // Admin gets all permissions
        $adminRole->givePermissionTo($permissions);

        // Editor gets specific permissions
        $editorRole->givePermissionTo([
            'manage heroes',
            'manage items',
            'manage arcanas',
            'manage tierlists',
            'manage patch_notes',
            'like builds',
            'comment builds',
            'vote tierlist',
        ]);

        // User gets basic permissions
        $userRole->givePermissionTo([
            'manage builds', // user can manage their own builds
            'like builds',
            'comment builds', 
            'vote tierlist',
        ]);
    }
}
