<?php

return [
    'sidebars' => [
        [
            'title' => null,
            'menus' => [
                ['title' => 'Overview', 'route' => 'owner.dashboard', 'default_params' => null, 'svg_icon' => '<i class="bi bi-house"></i>', 'permissions' => [], 'tags' => ['owner/dashboard'], 'menus' => []],
                ['title' => 'My Units', 'route' => 'owner.units', 'default_params' => null, 'svg_icon' => '<i class="bi bi-buildings"></i>', 'permissions' => [], 'tags' => ['owner/units'], 'menus' => []],
                ['title' => 'Tenants', 'route' => 'owner.tenants', 'default_params' => null, 'svg_icon' => '<i class="bi bi-people"></i>', 'permissions' => [], 'tags' => ['owner/tenants'], 'menus' => []],
                ['title' => 'Lease Information', 'route' => 'owner.leases', 'default_params' => null, 'svg_icon' => '<i class="bi bi-file-earmark-text"></i>', 'permissions' => [], 'tags' => ['owner/leases'], 'menus' => []],
                ['title' => 'Charges & Invoices', 'route' => 'owner.charges', 'default_params' => null, 'svg_icon' => '<i class="bi bi-receipt"></i>', 'permissions' => [], 'tags' => ['owner/charges'], 'menus' => []],
                ['title' => 'Maintenance', 'route' => 'owner.maintenance', 'default_params' => null, 'svg_icon' => '<i class="bi bi-tools"></i>', 'permissions' => [], 'tags' => ['owner/maintenance'], 'menus' => []],
                ['title' => 'Payment History', 'route' => 'owner.payment-history', 'default_params' => null, 'svg_icon' => '<i class="bi bi-clock-history"></i>', 'permissions' => [], 'tags' => ['owner/payment-history'], 'menus' => []],
                ['title' => 'Notifications', 'route' => 'owner.notifications', 'default_params' => null, 'svg_icon' => '<i class="bi bi-bell"></i>', 'permissions' => [], 'tags' => ['owner/notifications'], 'menus' => []],
            ],
        ],
    ],
];
