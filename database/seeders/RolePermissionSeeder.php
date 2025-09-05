<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rolePermissionLists = [
            'admin' => [
                'admin',
            ],
            'lecturer' => [
                'lecturer',
            ],
            'student' => [
                'student',
            ],
        ];

        foreach ($rolePermissionLists as $roleName => $permissions) {

            foreach ($permissions as $permissionName) {
                Permission::firstOrCreate(['name' => $permissionName]);
            }

            $role = Role::firstOrCreate(['name' => $roleName]);

            $role->syncPermissions($permissions);
        }
    }
}
