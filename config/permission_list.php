<?php

return [
    'user' => [
        'view_user',
        'create_user',
        'update_user',
        'del_user',
        'lock_user',
        'activate_user'
    ],
    'admin' => [
        'view_admin',
        'create_admin',
        'update_admin',
        'del_admin',
        'lock_admin',
        'activate_admin',
    ],
    'role' => [
        'view_role',
        'create_role',
        'update_role',
        'del_role',
        'activate_role',
    ],
    'property' => ['view_property', 'create_property', 'update_property', 'delete_property'],
    'building' => ['view_building', 'create_building', 'update_building', 'delete_building'],
    'unit' => ['view_unit', 'create_unit', 'update_unit', 'delete_unit'],
    'lease' => ['view_lease', 'create_lease', 'update_lease', 'delete_lease'],
    'maintenance_request' => ['view_maintenance_request', 'update_maintenance_request'],
    'invoice' => ['view_invoice', 'update_invoice'],
    'charge_type' => ['view_charge_type', 'create_charge_type', 'update_charge_type', 'delete_charge_type'],
    'report' => ['view_report'],
    'notification' => ['view_notification', 'create_notification'],
    'tenant' => ['view_tenant', 'create_tenant', 'update_tenant', 'delete_tenant'],
    'property_owner' => ['view_property_owner', 'create_property_owner', 'update_property_owner', 'delete_property_owner'],
    'staff' => ['view_staff', 'create_staff', 'update_staff', 'delete_staff'],
];
