<?php

return [
    /**
     * Top-level "SMS Gateway" tab on the admin Configure screen.
     */
    [
        'key' => 'textify',
        'name' => 'textify::app.admin.configuration.title',
        'info' => 'textify::app.admin.configuration.info',
        'sort' => 7,
    ],

    /**
     * General card + its settings group — default/fallback provider, activity
     * tracking, logging and a built-in "Send test SMS" tool.
     */
    [
        'key' => 'textify.general',
        'name' => 'textify::app.admin.configuration.general.title',
        'info' => 'textify::app.admin.configuration.general.info',
        'icon_class' => 'config-icon-textify',
        'sort' => 1,
    ], [
        'key' => 'textify.general.settings',
        'name' => 'textify::app.admin.configuration.section.settings',
        'info' => 'textify::app.admin.configuration.section-info.settings',
        'sort' => 1,
        'fields' => [
            [
                'name' => 'enabled',
                'title' => 'textify::app.admin.configuration.general.enabled',
                'type' => 'boolean',
                'default' => false,
                'info' => 'textify::app.admin.configuration.general.enabled-info',
            ], [
                'name' => 'default_provider',
                'title' => 'textify::app.admin.configuration.general.default-provider',
                'type' => 'select',
                'default' => 'log',
                'options' => [
                    ['title' => 'textify::app.admin.configuration.providers.mimsms', 'value' => 'mimsms'],
                    ['title' => 'textify::app.admin.configuration.providers.revesms', 'value' => 'revesms'],
                    ['title' => 'textify::app.admin.configuration.providers.bulksmsbd', 'value' => 'bulksmsbd'],
                    ['title' => 'textify::app.admin.configuration.providers.alphasms', 'value' => 'alphasms'],
                    ['title' => 'textify::app.admin.configuration.providers.esms', 'value' => 'esms'],
                    ['title' => 'textify::app.admin.configuration.providers.dhorola', 'value' => 'dhorola'],
                    ['title' => 'textify::app.admin.configuration.providers.twilio', 'value' => 'twilio'],
                    ['title' => 'textify::app.admin.configuration.providers.nexmo', 'value' => 'nexmo'],
                    ['title' => 'textify::app.admin.configuration.providers.log', 'value' => 'log'],
                    ['title' => 'textify::app.admin.configuration.providers.array', 'value' => 'array'],
                ],
            ], [
                'name' => 'fallback_provider',
                'title' => 'textify::app.admin.configuration.general.fallback-provider',
                'type' => 'select',
                'default' => '',
                'info' => 'textify::app.admin.configuration.general.fallback-provider-info',
                'options' => [
                    ['title' => 'textify::app.admin.configuration.providers.none', 'value' => ''],
                    ['title' => 'textify::app.admin.configuration.providers.mimsms', 'value' => 'mimsms'],
                    ['title' => 'textify::app.admin.configuration.providers.revesms', 'value' => 'revesms'],
                    ['title' => 'textify::app.admin.configuration.providers.bulksmsbd', 'value' => 'bulksmsbd'],
                    ['title' => 'textify::app.admin.configuration.providers.alphasms', 'value' => 'alphasms'],
                    ['title' => 'textify::app.admin.configuration.providers.esms', 'value' => 'esms'],
                    ['title' => 'textify::app.admin.configuration.providers.dhorola', 'value' => 'dhorola'],
                    ['title' => 'textify::app.admin.configuration.providers.twilio', 'value' => 'twilio'],
                    ['title' => 'textify::app.admin.configuration.providers.nexmo', 'value' => 'nexmo'],
                ],
            ], [
                'name' => 'activity_tracking_enabled',
                'title' => 'textify::app.admin.configuration.general.activity-tracking',
                'type' => 'boolean',
                'default' => false,
                'info' => 'textify::app.admin.configuration.general.activity-tracking-info',
            ], [
                'name' => 'activity_driver',
                'title' => 'textify::app.admin.configuration.general.activity-driver',
                'type' => 'select',
                'default' => 'database',
                'depends' => 'activity_tracking_enabled:1',
                'options' => [
                    ['title' => 'textify::app.admin.configuration.general.activity-driver-database', 'value' => 'database'],
                    ['title' => 'textify::app.admin.configuration.general.activity-driver-file', 'value' => 'file'],
                ],
            ], [
                'name' => 'logging_enabled',
                'title' => 'textify::app.admin.configuration.general.logging',
                'type' => 'boolean',
                'default' => true,
                'info' => 'textify::app.admin.configuration.general.logging-info',
            ], [
                'name' => 'log_successful',
                'title' => 'textify::app.admin.configuration.general.log-successful',
                'type' => 'boolean',
                'default' => false,
                'depends' => 'logging_enabled:1',
            ], [
                'name' => 'log_failed',
                'title' => 'textify::app.admin.configuration.general.log-failed',
                'type' => 'boolean',
                'default' => true,
                'depends' => 'logging_enabled:1',
            ], [
                'name' => 'test',
                'title' => 'textify::app.admin.configuration.general.test-send',
                'type' => 'blade',
                'path' => 'textify::configuration.test',
            ],
        ],
    ],

    /**
     * MimSMS.
     */
    [
        'key' => 'textify.mimsms',
        'name' => 'textify::app.admin.configuration.providers.mimsms',
        'info' => 'textify::app.admin.configuration.mimsms.info',
        'icon_class' => 'config-icon-textify',
        'sort' => 2,
    ], [
        'key' => 'textify.mimsms.credentials',
        'name' => 'textify::app.admin.configuration.section.credentials',
        'info' => 'textify::app.admin.configuration.section-info.credentials',
        'sort' => 1,
        'fields' => [
            [
                'name' => 'username',
                'title' => 'textify::app.admin.configuration.fields.username',
                'type' => 'text',
            ], [
                'name' => 'apikey',
                'title' => 'textify::app.admin.configuration.fields.api-key',
                'type' => 'password',
            ], [
                'name' => 'sender_id',
                'title' => 'textify::app.admin.configuration.fields.sender-id',
                'type' => 'text',
            ], [
                'name' => 'transaction_type',
                'title' => 'textify::app.admin.configuration.fields.transaction-type',
                'type' => 'select',
                'default' => 'T',
                'options' => [
                    ['title' => 'textify::app.admin.configuration.fields.transaction-transactional', 'value' => 'T'],
                    ['title' => 'textify::app.admin.configuration.fields.transaction-promotional', 'value' => 'P'],
                    ['title' => 'textify::app.admin.configuration.fields.transaction-dynamic', 'value' => 'D'],
                ],
            ], [
                'name' => 'campaign_id',
                'title' => 'textify::app.admin.configuration.fields.campaign-id',
                'type' => 'text',
            ], [
                'name' => 'base_uri',
                'title' => 'textify::app.admin.configuration.fields.base-uri',
                'type' => 'text',
                'default' => 'https://api.mimsms.com',
            ],
        ],
    ],

    /**
     * REVE SMS.
     */
    [
        'key' => 'textify.revesms',
        'name' => 'textify::app.admin.configuration.providers.revesms',
        'info' => 'textify::app.admin.configuration.revesms.info',
        'icon_class' => 'config-icon-textify',
        'sort' => 3,
    ], [
        'key' => 'textify.revesms.credentials',
        'name' => 'textify::app.admin.configuration.section.credentials',
        'info' => 'textify::app.admin.configuration.section-info.credentials',
        'sort' => 1,
        'fields' => [
            [
                'name' => 'apikey',
                'title' => 'textify::app.admin.configuration.fields.api-key',
                'type' => 'password',
            ], [
                'name' => 'secretkey',
                'title' => 'textify::app.admin.configuration.fields.secret-key',
                'type' => 'password',
            ], [
                'name' => 'client_id',
                'title' => 'textify::app.admin.configuration.fields.client-id',
                'type' => 'text',
            ], [
                'name' => 'sender_id',
                'title' => 'textify::app.admin.configuration.fields.sender-id',
                'type' => 'text',
            ], [
                'name' => 'base_uri',
                'title' => 'textify::app.admin.configuration.fields.base-uri',
                'type' => 'text',
                'default' => 'http://apismpp.revesms.com',
            ], [
                'name' => 'balance_uri',
                'title' => 'textify::app.admin.configuration.fields.balance-uri',
                'type' => 'text',
                'default' => 'http://apismpp.revesms.com',
            ],
        ],
    ],

    /**
     * BulkSMSBD.
     */
    [
        'key' => 'textify.bulksmsbd',
        'name' => 'textify::app.admin.configuration.providers.bulksmsbd',
        'info' => 'textify::app.admin.configuration.bulksmsbd.info',
        'icon_class' => 'config-icon-textify',
        'sort' => 4,
    ], [
        'key' => 'textify.bulksmsbd.credentials',
        'name' => 'textify::app.admin.configuration.section.credentials',
        'info' => 'textify::app.admin.configuration.section-info.credentials',
        'sort' => 1,
        'fields' => [
            [
                'name' => 'api_key',
                'title' => 'textify::app.admin.configuration.fields.api-key',
                'type' => 'password',
            ], [
                'name' => 'sender_id',
                'title' => 'textify::app.admin.configuration.fields.sender-id',
                'type' => 'text',
            ], [
                'name' => 'base_uri',
                'title' => 'textify::app.admin.configuration.fields.base-uri',
                'type' => 'text',
                'default' => 'http://bulksmsbd.net',
            ],
        ],
    ],

    /**
     * Alpha SMS.
     */
    [
        'key' => 'textify.alphasms',
        'name' => 'textify::app.admin.configuration.providers.alphasms',
        'info' => 'textify::app.admin.configuration.alphasms.info',
        'icon_class' => 'config-icon-textify',
        'sort' => 5,
    ], [
        'key' => 'textify.alphasms.credentials',
        'name' => 'textify::app.admin.configuration.section.credentials',
        'info' => 'textify::app.admin.configuration.section-info.credentials',
        'sort' => 1,
        'fields' => [
            [
                'name' => 'api_key',
                'title' => 'textify::app.admin.configuration.fields.api-key',
                'type' => 'password',
            ], [
                'name' => 'sender_id',
                'title' => 'textify::app.admin.configuration.fields.sender-id',
                'type' => 'text',
            ], [
                'name' => 'base_uri',
                'title' => 'textify::app.admin.configuration.fields.base-uri',
                'type' => 'text',
                'default' => 'https://api.sms.net.bd',
            ],
        ],
    ],

    /**
     * eSMS.
     */
    [
        'key' => 'textify.esms',
        'name' => 'textify::app.admin.configuration.providers.esms',
        'info' => 'textify::app.admin.configuration.esms.info',
        'icon_class' => 'config-icon-textify',
        'sort' => 6,
    ], [
        'key' => 'textify.esms.credentials',
        'name' => 'textify::app.admin.configuration.section.credentials',
        'info' => 'textify::app.admin.configuration.section-info.credentials',
        'sort' => 1,
        'fields' => [
            [
                'name' => 'api_token',
                'title' => 'textify::app.admin.configuration.fields.api-token',
                'type' => 'password',
            ], [
                'name' => 'sender_id',
                'title' => 'textify::app.admin.configuration.fields.sender-id',
                'type' => 'text',
            ], [
                'name' => 'base_uri',
                'title' => 'textify::app.admin.configuration.fields.base-uri',
                'type' => 'text',
                'default' => 'https://login.esms.com.bd',
            ],
        ],
    ],

    /**
     * DhorolaSMS.
     */
    [
        'key' => 'textify.dhorola',
        'name' => 'textify::app.admin.configuration.providers.dhorola',
        'info' => 'textify::app.admin.configuration.dhorola.info',
        'icon_class' => 'config-icon-textify',
        'sort' => 7,
    ], [
        'key' => 'textify.dhorola.credentials',
        'name' => 'textify::app.admin.configuration.section.credentials',
        'info' => 'textify::app.admin.configuration.section-info.credentials',
        'sort' => 1,
        'fields' => [
            [
                'name' => 'api_key',
                'title' => 'textify::app.admin.configuration.fields.api-key',
                'type' => 'password',
            ], [
                'name' => 'sender_id',
                'title' => 'textify::app.admin.configuration.fields.sender-id',
                'type' => 'text',
            ], [
                'name' => 'base_uri',
                'title' => 'textify::app.admin.configuration.fields.base-uri',
                'type' => 'text',
                'default' => 'https://api.dhorolasms.net',
            ],
        ],
    ],

    /**
     * Twilio.
     */
    [
        'key' => 'textify.twilio',
        'name' => 'textify::app.admin.configuration.providers.twilio',
        'info' => 'textify::app.admin.configuration.twilio.info',
        'icon_class' => 'config-icon-textify',
        'sort' => 8,
    ], [
        'key' => 'textify.twilio.credentials',
        'name' => 'textify::app.admin.configuration.section.credentials',
        'info' => 'textify::app.admin.configuration.section-info.credentials',
        'sort' => 1,
        'fields' => [
            [
                'name' => 'account_sid',
                'title' => 'textify::app.admin.configuration.fields.account-sid',
                'type' => 'text',
            ], [
                'name' => 'auth_token',
                'title' => 'textify::app.admin.configuration.fields.auth-token',
                'type' => 'password',
            ], [
                'name' => 'from',
                'title' => 'textify::app.admin.configuration.fields.from',
                'type' => 'text',
            ],
        ],
    ],

    /**
     * Nexmo (Vonage).
     */
    [
        'key' => 'textify.nexmo',
        'name' => 'textify::app.admin.configuration.providers.nexmo',
        'info' => 'textify::app.admin.configuration.nexmo.info',
        'icon_class' => 'config-icon-textify',
        'sort' => 9,
    ], [
        'key' => 'textify.nexmo.credentials',
        'name' => 'textify::app.admin.configuration.section.credentials',
        'info' => 'textify::app.admin.configuration.section-info.credentials',
        'sort' => 1,
        'fields' => [
            [
                'name' => 'api_key',
                'title' => 'textify::app.admin.configuration.fields.api-key',
                'type' => 'text',
            ], [
                'name' => 'api_secret',
                'title' => 'textify::app.admin.configuration.fields.api-secret',
                'type' => 'password',
            ], [
                'name' => 'from',
                'title' => 'textify::app.admin.configuration.fields.from',
                'type' => 'text',
                'default' => 'Vonage APIs',
            ],
        ],
    ],
];
