<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = config('permission_list');

        //create or update permissions
        foreach ($permissions as $module => $perms) {
            foreach ($perms as $perm) {
                Permission::updateOrCreate(['name' => $perm]);
            }
        }

        //create roles with permissions
        $roles = [
            'Staff' => [
                'view_user',
                'create_user',
                'update_user',
                'del_user',
                'lock_user',
                'activate_user'
            ],
            'System Admin' => [],
        ];

        foreach ($roles as $roleName => $permissions) {
            if ($roleName === 'System Admin') {
                $permissionList = Permission::all()->pluck('name')->toArray();

                $role = Role::updateOrCreate(['name' => $roleName]);
                $role->syncPermissions($permissionList);
            } else {
                $role = Role::updateOrCreate(['name' => $roleName]);
                $role->syncPermissions($permissions);
            }
        }
    }
}
