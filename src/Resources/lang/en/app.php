<?php

return [
    'admin' => [
        'acl' => [
            'title' => 'SMS Gateway',
            'test' => 'Send Test SMS',
        ],

        'configuration' => [
            'title' => 'SMS Gateway',
            'info' => 'Configure SMS providers (Textify) and send transactional messages such as OTPs and order updates.',

            'section' => [
                'settings' => 'Settings',
                'credentials' => 'Credentials',
            ],

            'section-info' => [
                'settings' => 'Select the active provider and configure tracking, logging and test messages.',
                'credentials' => 'Enter the API credentials for this gateway. Fields left blank fall back to your Textify config / .env values.',
            ],

            'general' => [
                'title' => 'General',
                'info' => 'Choose the active SMS provider and configure tracking, logging and test messages.',
                'enabled' => 'Enable SMS Gateway',
                'enabled-info' => 'When enabled, the settings below override the Textify config/env values used by your application.',
                'default-provider' => 'Default Provider',
                'fallback-provider' => 'Fallback Provider',
                'fallback-provider-info' => 'Used automatically when the default provider fails to send. Leave as "None" to disable.',
                'activity-tracking' => 'Enable Activity Tracking',
                'activity-tracking-info' => 'Store every SMS attempt for auditing and reporting.',
                'activity-driver' => 'Activity Storage',
                'activity-driver-database' => 'Database',
                'activity-driver-file' => 'Log File',
                'logging' => 'Enable Logging',
                'logging-info' => 'Write SMS activity to the Laravel log for debugging.',
                'log-successful' => 'Log Successful Messages',
                'log-failed' => 'Log Failed Messages',
                'test-send' => 'Send Test SMS',
            ],

            'providers' => [
                'none' => 'None',
                'mimsms' => 'MimSMS',
                'revesms' => 'REVE SMS',
                'bulksmsbd' => 'BulkSMSBD',
                'alphasms' => 'Alpha SMS',
                'esms' => 'eSMS',
                'dhorola' => 'DhorolaSMS',
                'twilio' => 'Twilio',
                'nexmo' => 'Nexmo (Vonage)',
                'log' => 'Log (testing)',
                'array' => 'Array (testing)',
            ],

            'fields' => [
                'username' => 'Username',
                'api-key' => 'API Key',
                'api-secret' => 'API Secret',
                'api-token' => 'API Token',
                'secret-key' => 'Secret Key',
                'client-id' => 'Client ID',
                'sender-id' => 'Sender ID',
                'campaign-id' => 'Campaign ID',
                'base-uri' => 'Base URL',
                'balance-uri' => 'Balance URL',
                'account-sid' => 'Account SID',
                'auth-token' => 'Auth Token',
                'from' => 'From / Sender',
                'transaction-type' => 'Transaction Type',
                'transaction-transactional' => 'Transactional',
                'transaction-promotional' => 'Promotional',
                'transaction-dynamic' => 'Dynamic',
            ],

            'mimsms' => ['info' => 'Credentials for the MimSMS gateway (mimsms.com).'],
            'revesms' => ['info' => 'Credentials for the REVE SMS gateway (revesms.com).'],
            'bulksmsbd' => ['info' => 'Credentials for the BulkSMSBD gateway (bulksmsbd.net).'],
            'alphasms' => ['info' => 'Credentials for the Alpha SMS gateway (sms.net.bd).'],
            'esms' => ['info' => 'Credentials for the eSMS gateway (esms.com.bd).'],
            'dhorola' => ['info' => 'Credentials for the DhorolaSMS gateway (dhorolasms.net).'],
            'twilio' => ['info' => 'Credentials for Twilio (twilio.com).'],
            'nexmo' => ['info' => 'Credentials for Nexmo / Vonage (vonage.com).'],

            'test' => [
                'phone-placeholder' => 'Phone number',
                'message-placeholder' => 'Message',
                'default-message' => 'Test SMS from Bagisto Textify.',
                'send-button' => 'Send Test',
                'sending' => 'Sending…',
                'info' => 'Sends a real SMS through the currently saved provider. Save your changes before testing.',
                'success' => 'Test SMS sent successfully.',
                'failed' => 'Could not send test SMS: :error',
                'unknown-error' => 'Unknown error.',
                'disabled' => 'Enable the SMS Gateway and save before sending a test message.',
            ],
        ],
    ],
];
