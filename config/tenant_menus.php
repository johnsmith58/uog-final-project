<?php

return [
    'sidebars' => [
        [
            'title' => null,
            'menus' => [
                ['title' => 'portal.overview', 'route' => 'tenant.dashboard', 'default_params' => null, 'svg_icon' => '<i class="bi bi-house"></i>', 'permissions' => [], 'tags' => ['tenant/dashboard'], 'menus' => []],
                ['title' => 'portal.my_lease', 'route' => 'tenant.lease', 'default_params' => null, 'svg_icon' => '<i class="bi bi-file-earmark-text"></i>', 'permissions' => [], 'tags' => ['tenant/lease'], 'menus' => []],
                ['title' => 'portal.invoices_payments', 'route' => 'tenant.invoices', 'default_params' => null, 'svg_icon' => '<i class="bi bi-receipt"></i>', 'permissions' => [], 'tags' => ['tenant/invoices'], 'menus' => []],
                ['title' => 'portal.maintenance', 'route' => 'tenant.maintenance', 'default_params' => null, 'svg_icon' => '<i class="bi bi-tools"></i>', 'permissions' => [], 'tags' => ['tenant/maintenance'], 'menus' => []],
                ['title' => 'portal.payment_history', 'route' => 'tenant.payment-history', 'default_params' => null, 'svg_icon' => '<i class="bi bi-clock-history"></i>', 'permissions' => [], 'tags' => ['tenant/payment-history'], 'menus' => []],
                ['title' => 'portal.contact_support', 'route' => 'tenant.contact-support', 'default_params' => null, 'svg_icon' => '<i class="bi bi-chat"></i>', 'permissions' => [], 'tags' => ['tenant/contact-support'], 'menus' => []],
                ['title' => 'notifications.notifications', 'route' => 'tenant.notifications', 'default_params' => null, 'svg_icon' => '<i class="bi bi-bell"></i>', 'permissions' => [], 'tags' => ['tenant/notifications'], 'menus' => []],
            ],
        ],
    ],
];
