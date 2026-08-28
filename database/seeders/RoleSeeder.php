<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = config('permission_list');

        // create or update permissions
        foreach ($permissions as $module => $perms) {
            foreach ($perms as $perm) {
                Permission::updateOrCreate(['name' => $perm]);
            }
        }

        // create roles with permissions
        $roles = [
            // office
            'System Admin' => [],
            'Property Manager' => [
                'view_property',
                'view_building', 'create_building', 'update_building', 'delete_building',
                'view_unit', 'create_unit', 'update_unit', 'delete_unit',
                'view_lease', 'create_lease', 'update_lease', 'delete_lease',
                'view_maintenance_request', 'update_maintenance_request',
                'view_invoice', 'update_invoice',
                'view_charge_type', 'create_charge_type', 'update_charge_type', 'delete_charge_type',
                'view_report',
                'view_notification', 'create_notification',
                'view_tenant', 'create_tenant', 'update_tenant', 'delete_tenant',
                'view_property_owner', 'create_property_owner', 'update_property_owner', 'delete_property_owner',
                'view_staff', 'create_staff', 'update_staff', 'delete_staff',
            ],
            'Assistant Property Manager' => [
                'view_property',
                'view_building',
                'view_unit',
                'view_lease',
                'view_maintenance_request',
                'view_invoice', 'update_invoice',
                'view_notification',
                'view_tenant',
                'view_property_owner',
                'view_staff',
            ],
            'Receptionist' => [],
            'Accountant' => [],
            'Maintenance Staff' => [],
            'Security Officer' => [],
            'Cleaner' => [],
            'Customer Service Officer' => [],
            'Technician' => [],

            // customer
            'Landlord' => [],
            'Tenant' => [],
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
