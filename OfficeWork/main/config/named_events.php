<?php

return [
     'status_changed_to' => [
         'description' => 'status changes to',
         'allowed_entities' => ['work_order', 'sale'], // Commission only for work_order and sale
         'available_for' => ['notification', 'commission', 'print'],
         'inputs' => [
             'status' => [
                 'type' => 'array',
                 'required' => true,
                 'description' => 'Select one status to trigger this event',
                 'validation' => 'array|min:1',
                 'source' => 'dynamic',
             ],
         ],
         'actions' => [
             'notification' => [
                 'configurable' => [
                     'template' => 'string',
                     'channels' => ['email', 'sms'],
                     'recipient' => 'string',
                     'subject' => 'string',
                 ],
                 'conditions' => [
                     'status' => 'array',
                 ],
             ],
             'commission' => [
                 'handler' => '',
                 'configurable' => [],
                 'conditions' => [
                     'status' => 'array',
                 ],
             ],
            'work_order_completion' => [
                'handler' => 'handleWorkOrderCompletion',
                'configurable' => [
                    'enabled_actions' => 'array',
                ],
                'conditions' => [
                    'status' => 'array',
                ],
            ],
            'warranty_calculation' => [
                'handler' => 'calculateWarranty',
                'configurable' => [
                    'warranty_period_days' => 'integer',
                ],
                'conditions' => [
                    'status' => 'array',
                ],
            ],
            'clear_location' => [
                'handler' => 'clearAssetLocation',
                'configurable' => [],
                'conditions' => [
                    'status' => 'array',
                ],
            ],
         ],
    ],

    'status_changed' => [
        'description' => 'status changes',
        'allowed_entities' => ['work_order', 'sale'], // Commission only for work_order and sale
        'available_for' => ['notification', 'commission'],
        'inputs' => [],
        'actions' => [
            'notification' => [
                'configurable' => [
                    'template' => 'string',
                    'channels' => ['email', 'sms'],
                    'recipient' => 'string',
                    'subject' => 'string',
                ],
                'conditions' => [],
            ],
            'commission' => [
                'handler' => '',
                'configurable' => [],
                'conditions' => [
                    'status' => 'array',
                ],
            ],
        ],
    ],

    'created' => [
        'description' => 'created',
        'allowed_entities' => ['work_order', 'sale', 'lead', 'quote', 'invoice'],
        'available_for' => ['notification'],
        'inputs' => [],
        'actions' => [
            'notification' => [
                'configurable' => [
                    'template' => 'string',
                    'channels' => ['email', 'sms'],
                    'recipient' => 'string',
                    'subject' => 'string',
                ],
                'conditions' => [],
            ],
        ],
    ],

    'send_document' => [
        'description' => 'send document',
        'allowed_entities' => ['work_order', 'sale', 'lead', 'quote', 'invoice'],
        'available_for' => ['notification', 'print'],
        'inputs' => [],
        'actions' => [
            'notification' => [
                'configurable' => [
                    'template' => 'string',
                    'channels' => ['email', 'sms'],
                    'recipient' => 'string',
                    'subject' => 'string',
                ],
                'conditions' => [],
            ],
        ],
    ],

    'assigned' => [
        'description' => 'assigned to',
        'allowed_entities' => ['work_order', 'sale', 'lead', 'task', 'schedule'],
        'available_for' => ['notification'],
        'inputs' => [
            'assigned_user_id' => [
                'type' => 'array',
                'required' => false,
                'description' => 'Select one or more users to trigger this event (optional)',
                'validation' => 'array|exists:users,id',
                'source' => 'dynamic', // Fetch users dynamically
            ],
        ],
        'actions' => [
            'notification' => [
                'configurable' => [
                    'template' => 'string',
                    'channels' => ['email', 'sms'],
                    'recipient' => 'string', // e.g., assigned_user.email
                    'subject' => 'string',
                ],
                'conditions' => [
                    'assigned_user_id' => 'array',
                ],
            ],
            'log_assignment' => [
                'handler' => '',
                'configurable' => [],
                'conditions' => [
                    'assigned_user_id' => 'array',
                ],
            ],
        ],
    ],

    'inventory' => [
        'description' => 'inventory',
        'allowed_entities' => ['inventory', 'inventory_category'],
        'available_for' => ['exceptional_commission'],
        'inputs' => [],
    ],

    'work_order_completion' => [
        'description' => 'work order completion',
        'allowed_entities' => ['work_order'],
        'available_for' => ['work_order_completion'],
        'inputs' => [],
        'actions' => [],
    ],
];
