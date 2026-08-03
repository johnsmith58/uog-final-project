<?php

return [
    "default_paginate" => 10,
    "date_format" => "Y-m-d",
    "datetime_format" => "Y-m-d H:i:s",
    "currency" => "MMK",
    "support" => [
        "management" => [
            "hotline" => env('PROPERTY_MANAGEMENT_HOTLINE', '02-XXX-XXXX (24/7)'),
            "email" => env('PROPERTY_MANAGEMENT_EMAIL', 'admin@propadmin.com'),
            "office" => env('PROPERTY_MANAGEMENT_OFFICE', 'Juristic Office, Ground Floor'),
            "hours" => env('PROPERTY_MANAGEMENT_HOURS', 'Mon–Fri 9AM–6PM'),
        ],
        "emergency" => [
            ["label" => "Maintenance Emergency", "number" => env('MAINTENANCE_EMERGENCY_PHONE', '081-000-MAINT'), "style" => "warning"],
            ["label" => "Security", "number" => env('SECURITY_EMERGENCY_PHONE', '081-000-SECU'), "style" => "primary"],
            ["label" => "Fire / Ambulance", "number" => env('FIRE_AMBULANCE_PHONE', '199 / 1669'), "style" => "danger"],
            ["label" => "Police", "number" => env('POLICE_PHONE', '191'), "style" => "secondary"],
        ],
    ],
];
