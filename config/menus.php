<?php

use App\Models\Role;

return [
    'sidebars' => [
        [
            'title' => 'default.main',
            'menus' => [
                [
                    'title' => 'default.dashboard',
                    'route' => 'admin.dashboard',
                    'default_params' => null,
                    'svg_icon' => "<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none'>
                          <rect x='2' y='2' width='9' height='9' rx='2' fill='currentColor'></rect>
                          <rect opacity='0.3' x='13' y='2' width='9' height='9' rx='2' fill='currentColor'></rect>
                          <rect opacity='0.3' x='13' y='13' width='9' height='9' rx='2' fill='currentColor'></rect>
                          <rect opacity='0.3' x='2' y='13' width='9' height='9' rx='2' fill='currentColor'></rect>
                        </svg>",
                    'permissions' => [],
                    'tags' => ['admin'],
                    'menus' => [],
                ],
            ],
        ],
        // [
        //     "title" => "Patient",
        //     "menus" => [
        //         [
        //             "title" => "Patient",
        //             "route" => "admin.users.index",
        //             "default_params" => [
        //                 "page" => 1,
        //                 "per_page" => 10,
        //                 "order_by" => "desc"
        //             ],
        //             "svg_icon" => '<i class="bi bi-people-fill"></i>',
        //             "permissions" => ['view_user'],
        //             "tags" => ["users", "users/*"],
        //             "menus" => []
        //         ],
        //         [
        //             "title" => "Patient Default Folder",
        //             "route" => "admin.patient_default_folder.index",
        //             "default_params" => [
        //                 "page" => 1,
        //                 "per_page" => 10,
        //                 "order_by" => "desc"
        //             ],
        //             "svg_icon" => '<i class="bi bi-folder2-open"></i>',
        //             "permissions" => [],
        //             "tags" => ["patient_default_folder", "patient_default_folder/*"],
        //             "menus" => []
        //         ],
        //         [
        //             "title" => "Invoices",
        //             "route" => "admin.invoices.index",
        //             "default_params" => [
        //                 "page" => 1,
        //                 "per_page" => 10,
        //                 "order_by" => "desc"
        //             ],
        //             "svg_icon" => '<i class="bi bi-receipt-cutoff"></i>',
        //             "permissions" => [],
        //             "tags" => ["invoices", "invoices/*"],
        //             "menus" => []
        //         ]
        //     ]
        // ],
        // [
        //     "title" => "Content Management",
        //     "menus" => [
        //         [
        //             "title" => "News",
        //             "svg_icon" => '<i class="bi bi-newspaper"></i>',
        //             "permissions" => ['view_news_category'],
        //             "tags" => ["news-categories", "news-categories/*", "news", "news/*"],
        //             "menus" => [
        //                 [
        //                     "title" => "News Category",
        //                     "route" => "admin.news-categories.index",
        //                     "default_params" => [
        //                         "page" => 1,
        //                         "per_page" => 10,
        //                         "order_by" => "desc"
        //                     ],
        //                     "svg_icon" => '<i class="bi bi-list-task"></i>',
        //                     "permissions" => ['view_news_category'],
        //                     "tags" => ["news-categories", "news-categories/*"],
        //                     "menus" => []
        //                 ],
        //                 [
        //                     "title" => "News",
        //                     "route" => "admin.news.index",
        //                     "default_params" => [
        //                         "page" => 1,
        //                         "per_page" => 10,
        //                         "order_by" => "desc"
        //                     ],
        //                     "svg_icon" => '<i class="bi bi-newspaper"></i>',
        //                     "permissions" => ['view_news'],
        //                     "tags" => ["news", "news/*"],
        //                     "menus" => []
        //                 ]
        //             ]
        //         ],
        //         [
        //             "title" => "FAQs",
        //             "route" => "admin.faqs.index",
        //             "default_params" => [
        //                 "page" => 1,
        //                 "per_page" => 10,
        //                 "order_by" => "desc"
        //             ],
        //             "svg_icon" => '<i class="bi bi-newspaper"></i>',
        //             "permissions" => ['view_faq'],
        //             "tags" => ["faqs", "faqs/*", "faq-categories", "faq-categories/*"],
        //             "menus" => [
        //                 [
        //                     "title" => "FAQ Category",
        //                     "route" => "admin.faq-categories.index",
        //                     "default_params" => [
        //                         "page" => 1,
        //                         "per_page" => 10,
        //                         "order_by" => "desc"
        //                     ],
        //                     "svg_icon" => '<i class="bi bi-list-task"></i>',
        //                     "permissions" => ['view_faq_category'],
        //                     "tags" => ["faq-categories", "faq-categories/*"],
        //                     "menus" => []
        //                 ],
        //                 [
        //                     "title" => "FAQs",
        //                     "route" => "admin.faqs.index",
        //                     "default_params" => [
        //                         "page" => 1,
        //                         "per_page" => 10,
        //                         "order_by" => "desc"
        //                     ],
        //                     "svg_icon" => '<i class="bi bi-newspaper"></i>',
        //                     "permissions" => ['view_faq'],
        //                     "tags" => ["faqs", "faqs/*"],
        //                     "menus" => []
        //                 ]
        //             ]
        //         ]
        //     ]
        // ],
        // [
        //     "title" => "Bookings",
        //     "menus" => [
        //         [
        //             "title" => "Services",
        //             "route" => "admin.services.index",
        //             "default_params" => [
        //                 "page" => 1,
        //                 "per_page" => 10,
        //                 "order_by" => "desc"
        //             ],
        //             "svg_icon" => '<i class="bi bi-list-task"></i>',
        //             "permissions" => ['view_service'],
        //             "tags" => ["services", "services/*"],
        //             "menus" => []
        //         ],
        //         [
        //             "title" => "Practitioner",
        //             "route" => "admin.practitioners.index",
        //             "default_params" => [
        //                 "page" => 1,
        //                 "per_page" => 10,
        //                 "order_by" => "desc"
        //             ],
        //             "svg_icon" => '<i class="bi bi-person-check-fill"></i>',
        //             "permissions" => ['view_practitioner'],
        //             "tags" => ["practitioners", "practitioners/*"],
        //             "menus" => []
        //         ],
        //         [
        //             "title" => "Consultation Methods",
        //             "route" => "admin.consultation_methods.index",
        //             "default_params" => [
        //                 "page" => 1,
        //                 "per_page" => 10,
        //                 "order_by" => "desc"
        //             ],
        //             "svg_icon" => '<i class="bi bi-list-task"></i>',
        //             "permissions" => ['view_consultation_method'],
        //             "tags" => ["consultation_methods", "consultation_methods/*"],
        //             "menus" => []
        //         ],
        //         [
        //             "title" => "Bookings",
        //             "route" => "admin.bookings.index",
        //             "default_params" => [
        //                 "page" => 1,
        //                 "per_page" => 10,
        //                 "order_by" => "desc"
        //             ],
        //             "svg_icon" => '<i class="bi bi-calendar2-check-fill"></i>',
        //             "permissions" => ["view_booking"],
        //             "tags" => ["bookings", "bookings/*"],
        //             "menus" => []
        //         ],
        //         [
        //             "title" => "Online Appointment Booking",
        //             "route" => "admin.online_appointment_booking.index",
        //             "default_params" => [
        //                 "page" => 1,
        //                 "per_page" => 10,
        //                 "order_by" => "desc"
        //             ],
        //             "svg_icon" => '<i class="bi bi-calendar-week"></i>',
        //             "permissions" => [],
        //             "tags" => ["online_appointment_booking", "online_appointment_booking/*"],
        //             "menus" => []
        //         ],
        //     ]
        // ],
        [
            'title' => 'default.user_management',
            'menus' => [
                [
                    'title' => 'default.staff',
                    'route' => 'admin.admins.index',
                    'default_params' => [
                        'page' => 1,
                        'per_page' => 10,
                        'order_by' => 'desc',
                    ],
                    'svg_icon' => '<i class="bi bi-person-gear"></i>',
                    'permissions' => ['view_staff'],
                    'tags' => ['admins', 'admins/*'],
                    'menus' => [],
                ],
                [
                    'title' => 'default.property_owner',
                    'route' => 'admin.property-owners.index',
                    'default_params' => [
                        'page' => 1,
                        'per_page' => 10,
                        'order_by' => 'desc',
                    ],
                    'svg_icon' => '<i class="bi bi-person-check"></i>',
                    'permissions' => ['view_property_owner'],
                    'tags' => ['property-owners', 'property-owners/*'],
                    'menus' => [],
                ],
                [
                    'title' => 'default.tenant',
                    'route' => 'admin.tenants.index',
                    'default_params' => [
                        'page' => 1,
                        'per_page' => 10,
                        'order_by' => 'desc',
                    ],
                    'svg_icon' => '<i class="bi bi-people-fill"></i>',
                    'permissions' => ['view_tenant'],
                    'tags' => ['tenants', 'tenants/*'],
                    'menus' => [],
                ],
                [
                    'title' => 'default.role',
                    'route' => 'admin.roles.index',
                    'default_params' => [
                        'page' => 1,
                        'per_page' => 10,
                        'order_by' => 'desc',
                    ],
                    'svg_icon' => '<i class="bi bi-shield-lock"></i>',
                    'permissions' => ['view_role'],
                    'tags' => ['roles', 'roles/*'],
                    'menus' => [],
                ],
            ],
        ],
        [
            'title' => 'default.buildings_units',
            'menus' => [
                [
                    'title' => 'default.buildings_and_units',
                    'default_params' => [
                        'page' => 1,
                        'per_page' => 10,
                        'order_by' => 'desc',
                    ],
                    'svg_icon' => '<i class="bi bi-buildings"></i>',
                    'permissions' => ['view_property'],
                    'tags' => ['properties', 'properties/*'],
                    'menus' => [
                        [
                            'title' => 'default.property',
                            'route' => 'admin.properties.index',
                            'default_params' => [
                                'page' => 1,
                                'per_page' => 10,
                                'order_by' => 'desc',
                            ],
                            'svg_icon' => '<i class="bi bi-house-door"></i>',
                            'permissions' => ['view_property'],
                            'tags' => ['properties', 'properties/*'],
                            'menus' => [],
                        ],
                        [
                            'title' => 'default.building',
                            'route' => 'admin.buildings.index',
                            'default_params' => [
                                'page' => 1,
                                'per_page' => 10,
                                'order_by' => 'desc',
                            ],
                            'svg_icon' => '<i class="bi bi-buildings"></i>',
                            'permissions' => ['view_building'],
                            'tags' => ['buildings', 'buildings/*'],
                            'menus' => [],
                        ],
                        [
                            'title' => 'default.unit',
                            'route' => 'admin.units.index',
                            'default_params' => [
                                'page' => 1,
                                'per_page' => 10,
                                'order_by' => 'desc',
                            ],
                            'svg_icon' => '<i class="bi bi-door-open"></i>',
                            'permissions' => ['view_unit'],
                            'tags' => ['units', 'units/*'],
                            'menus' => [],
                        ],
                        [
                            'title' => 'room_owners.title',
                            'route' => 'admin.room-owners.index',
                            'default_params' => null,
                            'svg_icon' => '<i class="bi bi-person-plus"></i>',
                            'permissions' => ['view_unit'],
                            'roles' => [Role::$systemAdmin],
                            'tags' => ['room-owners'],
                            'menus' => [],
                        ],
                    ],
                ],
                [
                    'title' => 'default.lease',
                    'route' => 'admin.leases.index',
                    'default_params' => [
                        'page' => 1,
                        'per_page' => 10,
                        'order_by' => 'desc',
                    ],
                    'svg_icon' => '<i class="bi bi-file-earmark-text"></i>',
                    'permissions' => ['view_lease'],
                    'tags' => ['leases', 'leases/*'],
                    'menus' => [],
                ],
                [
                    'title' => 'default.maintenance_requests',
                    'route' => 'admin.maintenance-requests.index',
                    'default_params' => null,
                    'svg_icon' => '<i class="bi bi-tools"></i>',
                    'permissions' => ['view_maintenance_request'],
                    'tags' => ['maintenance-requests', 'maintenance-requests/*'],
                    'menus' => [],
                ],
                [
                    'title' => 'default.invoices',
                    'route' => 'admin.invoices.index',
                    'default_params' => null,
                    'svg_icon' => '<i class="bi bi-credit-card"></i>',
                    'permissions' => ['view_invoice'],
                    'tags' => ['invoices', 'invoices/*'],
                    'menus' => [],
                ],
                [
                    'title' => 'default.charge_types',
                    'route' => 'admin.charge-types.index',
                    'default_params' => null,
                    'svg_icon' => '<i class="bi bi-cash-coin"></i>',
                    'permissions' => ['view_charge_type'],
                    'tags' => ['charge-types', 'charge-types/*'],
                    'menus' => [],
                ],
                [
                    'title' => 'default.reports',
                    'route' => 'admin.reports.financial.index',
                    'default_params' => null,
                    'svg_icon' => '<i class="bi bi-bar-chart-line"></i>',
                    'permissions' => ['view_report'],
                    'tags' => ['reports/financial'],
                    'menus' => [],
                ],
            ],
        ],
        [
            'title' => 'notifications.communication_centre',
            'menus' => [
                [
                    'title' => 'notifications.notifications',
                    'route' => 'admin.notifications.index',
                    'default_params' => null,
                    'svg_icon' => '<i class="bi bi-bell"></i>',
                    'permissions' => ['view_notification'],
                    'tags' => ['notifications', 'notifications/*'],
                    'menus' => [],
                ],
            ],
        ],
        [
            'title' => 'default.setting',
            'menus' => [
                [
                    'title' => 'default.setting',
                    'route' => 'admin.settings.audit-logs.index',
                    'svg_icon' => '<i class="bi bi-gear"></i>',
                    'permissions' => [],
                    'tags' => ['settings/*'],
                    'menus' => [
                        [
                            'title' => 'default.audit_log',
                            'route' => 'admin.settings.audit-logs.index',
                            'default_params' => null,
                            'svg_icon' => '<i class="bi bi-door-open-fill"></i>',
                            'permissions' => [],
                            'tags' => ['settings/audit-log'],
                            'menus' => [],
                        ],
                        // [
                        //     "title" => "Booking Reminder",
                        //     "route" => "admin.settings.booking-reminder.index",
                        //     "default_params" => null,
                        //     "svg_icon" => '<i class="bi bi-door-open-fill"></i>',
                        //     "permissions" => ["view_booking_reminder"],
                        //     "tags" => ["settings/booking-reminder"],
                        //     "menus" => []
                        // ]
                    ],
                ],
            ],
        ],
    ],
];
