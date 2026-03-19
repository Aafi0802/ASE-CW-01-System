<?php

return [
    'roles' => [
        'admin' => 'Admin (Head Office)',
        'rdc_staff' => 'RDC Staff',
        'logistics_staff' => 'Logistics/Driver',
        'customer' => 'Retail Customer',
    ],

    // Matrix: key = feature/page, value = allowed roles (or [] = public)
    'matrix' => [
        'Public Catalog' => [
            'routes' => ['catalog', '/'],
            'access' => [
                'public' => true,
            ],
        ],

        'Dashboard' => [
            'routes' => ['dashboard'],
            'access' => [
                'admin' => 'read',
                'rdc_staff' => 'read',
                'logistics_staff' => 'read',
                'customer' => 'read',
            ],
        ],

        'Products (List)' => [
            'routes' => ['products.index'],
            'access' => [
                'admin' => 'read',
                'rdc_staff' => 'read',
                'logistics_staff' => 'read',
                'customer' => 'read',
            ],
        ],
        'Products (Create/Edit/Delete)' => [
            'routes' => ['products.create', 'products.store', 'products.edit', 'products.update', 'products.destroy'],
            'access' => [
                'admin' => 'write',
                'rdc_staff' => 'deny',
                'logistics_staff' => 'deny',
                'customer' => 'deny',
            ],
        ],

        'Orders (List/Detail)' => [
            'routes' => ['orders.index', 'orders.show'],
            'access' => [
                'admin' => 'read',
                'rdc_staff' => 'read (scoped)',
                'logistics_staff' => 'read',
                'customer' => 'read (own)',
            ],
        ],
        'Orders (Create)' => [
            'routes' => ['orders.create', 'orders.store'],
            'access' => [
                'admin' => 'deny',
                'rdc_staff' => 'deny',
                'logistics_staff' => 'deny',
                'customer' => 'write',
            ],
        ],
        'Orders (Update Status)' => [
            'routes' => ['orders.update'],
            'access' => [
                'admin' => 'write',
                'rdc_staff' => 'write (scoped)',
                'logistics_staff' => 'write',
                'customer' => 'deny',
            ],
        ],
        'Invoices (View)' => [
            'routes' => ['orders.invoice'],
            'access' => [
                'admin' => 'read',
                'rdc_staff' => 'read (scoped)',
                'logistics_staff' => 'read',
                'customer' => 'read (own)',
            ],
        ],

        'Inventory (View)' => [
            'routes' => ['inventory.index'],
            'access' => [
                'admin' => 'read',
                'rdc_staff' => 'read (scoped)',
                'logistics_staff' => 'deny',
                'customer' => 'deny',
            ],
        ],

        'Stock Transfers' => [
            'routes' => ['stock-transfers.*'],
            'access' => [
                'admin' => 'write',
                'rdc_staff' => 'write',
                'logistics_staff' => 'deny',
                'customer' => 'deny',
            ],
        ],

        'Deliveries (List/Detail)' => [
            'routes' => ['deliveries.index', 'deliveries.show'],
            'access' => [
                'admin' => 'read',
                'rdc_staff' => 'read',
                'logistics_staff' => 'read',
                'customer' => 'read (own)',
            ],
        ],
        'Deliveries (Update)' => [
            'routes' => ['deliveries.update'],
            'access' => [
                'admin' => 'write',
                'rdc_staff' => 'deny',
                'logistics_staff' => 'write',
                'customer' => 'deny',
            ],
        ],
        'Driver Routes' => [
            'routes' => ['driver.routes'],
            'access' => [
                'admin' => 'read',
                'rdc_staff' => 'deny',
                'logistics_staff' => 'read (own)',
                'customer' => 'deny',
            ],
        ],

        'Permissions Matrix (Admin)' => [
            'routes' => ['admin.permissions'],
            'access' => [
                'admin' => 'read',
                'rdc_staff' => 'deny',
                'logistics_staff' => 'deny',
                'customer' => 'deny',
            ],
        ],
    ],
];

