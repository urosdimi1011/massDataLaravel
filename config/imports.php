<?php

return [
    'import_types' => [
        'orders' => [
            'label' => 'Import Orders',
            'permission_required' => 'import-orders',
            'files' => [
                'file1' => [
                    'label' => 'File 1',
                    'headers_to_db' => [
                        'order_date' => [
                            'label' => 'Order Date',
                            'type' => 'date',
                            'validation' => ['required']
                        ],
                        'channel' => [
                            'label' => 'Channel',
                            'type' => 'string',
                            'validation' => ['required', 'in' => ['PT', 'Amazon']]
                        ],
                        'sku' => [
                            'label' => 'SKU',
                            'type' => 'string',
                            'validation' => ['required', 'exists' => ['table' => 'products', 'column' => 'sku']]
                        ],
                        'item_description' => [
                            'label' => 'Item Description',
                            'type' => 'string',
                            'validation' => ['nullable']
                        ],
                        'origin' => [
                            'label' => 'Origin',
                            'type' => 'string',
                            'validation' => ['required']
                        ],
                        'so_num' => [
                            'label' => 'SO#',
                            'type' => 'string',
                            'validation' => ['required']
                        ],
                        'cost' => [
                            'label' => 'Cost',
                            'type' => 'double',
                            'validation' => ['required']
                        ],
                        'shipping_cost' => [
                            'label' => 'Shipping Cost',
                            'type' => 'double',
                            'validation' => ['required']
                        ],
                        'total_price' => [
                            'label' => 'Total Price',
                            'type' => 'double',
                            'validation' => ['required']
                        ]
                    ],
                    'update_or_create' => ['so_num', 'sku']
                ]
            ],
            'header_mapping' => [
                'file1' => [
                    'order_date' => ['Order Date', 'Date', 'Datum'],
                    'channel' => ['Channel', 'Sales Channel'],
                    'sku' => ['SKU', 'Product SKU'],
                    'item_description' => ['Item Description', 'Description'],
                    'origin' => ['Origin', 'Country'],
                    'so_num' => ['SO#', 'Sales Order', 'Order No'],
                    'cost' => ['Cost', 'Product Cost'],
                    'shipping_cost' => ['Shipping Cost', 'Shipping'],
                    'total_price' => ['Total Price', 'Total']
                ]
            ]
        ],

        'inventory' => [
            'label' => 'Import Inventory',
            'permission_required' => 'import-inventory',
            'files' => [
                'stock_file' => [
                    'label' => 'Stock File',
                    'headers_to_db' => [
                        'sku' => [
                            'label' => 'SKU',
                            'type' => 'string',
                            'validation' => ['required', 'exists' => ['table' => 'products', 'column' => 'sku']]
                        ],
                        'quantity' => [
                            'label' => 'Quantity',
                            'type' => 'integer',
                            'validation' => ['required', 'min:0']
                        ]
                    ],
                    'update_or_create' => ['sku']
                ]
            ],
            'header_mapping' => [
                'stock_file' => [
                    'sku' => ['SKU', 'Product Code'],
                    'quantity' => ['Quantity', 'Qty', 'Stock']
                ]
            ]
        ]
    ]
];
