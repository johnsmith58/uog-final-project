<?php

return [
    'sidebars' => [
        [
            'title' => null,
            'menus' => [
                ['title' => 'portal.overview', 'route' => 'owner.dashboard', 'default_params' => null, 'svg_icon' => '<i class="bi bi-house"></i>', 'permissions' => [], 'tags' => ['owner/dashboard'], 'menus' => []],
                ['title' => 'portal.my_units', 'route' => 'owner.units', 'default_params' => null, 'svg_icon' => '<i class="bi bi-buildings"></i>', 'permissions' => [], 'tags' => ['owner/units'], 'menus' => []],
                ['title' => 'portal.tenants', 'route' => 'owner.tenants', 'default_params' => null, 'svg_icon' => '<i class="bi bi-people"></i>', 'permissions' => [], 'tags' => ['owner/tenants'], 'menus' => []],
                ['title' => 'portal.lease_information', 'route' => 'owner.leases', 'default_params' => null, 'svg_icon' => '<i class="bi bi-file-earmark-text"></i>', 'permissions' => [], 'tags' => ['owner/leases'], 'menus' => []],
                ['title' => 'portal.charges_invoices', 'route' => 'owner.charges', 'default_params' => null, 'svg_icon' => '<i class="bi bi-receipt"></i>', 'permissions' => [], 'tags' => ['owner/charges'], 'menus' => []],
                ['title' => 'portal.maintenance', 'route' => 'owner.maintenance', 'default_params' => null, 'svg_icon' => '<i class="bi bi-tools"></i>', 'permissions' => [], 'tags' => ['owner/maintenance'], 'menus' => []],
                ['title' => 'portal.payment_history', 'route' => 'owner.payment-history', 'default_params' => null, 'svg_icon' => '<i class="bi bi-clock-history"></i>', 'permissions' => [], 'tags' => ['owner/payment-history'], 'menus' => []],
                ['title' => 'portal.tenant_rent_payments', 'route' => 'owner.rent-payments', 'default_params' => null, 'svg_icon' => '<i class="bi bi-cash-stack"></i>', 'permissions' => [], 'tags' => ['owner/rent-payments'], 'menus' => []],
                ['title' => 'notifications.notifications', 'route' => 'owner.notifications', 'default_params' => null, 'svg_icon' => '<i class="bi bi-bell"></i>', 'permissions' => [], 'tags' => ['owner/notifications'], 'menus' => []],
            ],
        ],
    ],
];
