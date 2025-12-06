<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RBACSeeder extends Seeder
{
    public function run()
    {
        // 1. Create Permissions
        $permissions = [
            ['module' => 'dashboard', 'action' => 'read', 'category' => 'General'],
            ['module' => 'integrations', 'action' => 'read', 'category' => 'System'],
            ['module' => 'users', 'action' => 'create', 'category' => 'User Management'],
            ['module' => 'users', 'action' => 'read', 'category' => 'User Management'],
            ['module' => 'users', 'action' => 'update', 'category' => 'User Management'],
            ['module' => 'users', 'action' => 'delete', 'category' => 'User Management'],
            ['module' => 'products', 'action' => 'delete', 'category' => 'Inventory'],
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(
                ['permission_module' => $perm['module'], 'permission_action' => $perm['action']],
                ['permission_description' => "Can {$perm['action']} {$perm['module']}", 'permission_category' => $perm['category']]
            );
        }

        // 2. Create Roles
        $adminRole = Role::firstOrCreate(
            ['role_name' => 'Admin'],
            ['role_is_default' => 1, 'role_created_at' => now()]
        );

        $operatorRole = Role::firstOrCreate(
            ['role_name' => 'Operator'],
            ['role_is_default' => 1, 'role_created_at' => now()]
        );

        // 3. Assign Permissions to Roles
        
        // Admin gets ALL permissions
        $allPermissions = Permission::all();
        $adminRole->permissions()->sync($allPermissions->pluck('id_permission'));

        // Operator gets limited permissions (No DELETE, No Dashboard, No Integrations)
        $operatorPermissions = Permission::whereNotIn('permission_action', ['delete'])
                                         ->whereNotIn('permission_module', ['dashboard', 'integrations'])
                                         ->get();
        $operatorRole->permissions()->sync($operatorPermissions->pluck('id_permission'));

        $this->command->info('RBAC Roles and Permissions seeded successfully.');
    }
}
