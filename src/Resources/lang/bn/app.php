<?php

return [
    'admin' => [
        'acl' => [
            'title' => 'এসএমএস গেটওয়ে',
            'test' => 'টেস্ট এসএমএস পাঠান',
        ],

        'configuration' => [
            'title' => 'এসএমএস গেটওয়ে',
            'info' => 'এসএমএস প্রোভাইডার (Textify) কনফিগার করুন এবং ওটিপি ও অর্ডার আপডেটের মতো ট্রান্স‍্যাকশনাল বার্তা পাঠান।',

            'section' => [
                'settings' => 'সেটিংস',
                'credentials' => 'ক্রেডেনশিয়াল',
            ],

            'section-info' => [
                'settings' => 'সক্রিয় প্রোভাইডার নির্বাচন করুন এবং ট্র্যাকিং, লগিং ও টেস্ট বার্তা কনফিগার করুন।',
                'credentials' => 'এই গেটওয়ের API ক্রেডেনশিয়াল দিন। ফাঁকা রাখা ফিল্ডগুলো আপনার Textify কনফিগ / .env মানে ফিরে যাবে।',
            ],

            'general' => [
                'title' => 'সাধারণ',
                'info' => 'সক্রিয় এসএমএস প্রোভাইডার নির্বাচন করুন এবং ট্র্যাকিং, লগিং ও টেস্ট বার্তা কনফিগার করুন।',
                'enabled' => 'এসএমএস গেটওয়ে চালু করুন',
                'enabled-info' => 'চালু থাকলে নিচের সেটিংসগুলো আপনার অ্যাপ্লিকেশনের Textify কনফিগ/env মানকে ওভাররাইড করবে।',
                'default-provider' => 'ডিফল্ট প্রোভাইডার',
                'fallback-provider' => 'ফলব্যাক প্রোভাইডার',
                'fallback-provider-info' => 'ডিফল্ট প্রোভাইডার ব্যর্থ হলে স্বয়ংক্রিয়ভাবে ব্যবহৃত হয়। বন্ধ রাখতে "None" রাখুন।',
                'activity-tracking' => 'অ্যাক্টিভিটি ট্র্যাকিং চালু করুন',
                'activity-tracking-info' => 'অডিট ও রিপোর্টিংয়ের জন্য প্রতিটি এসএমএস প্রচেষ্টা সংরক্ষণ করুন।',
                'activity-driver' => 'অ্যাক্টিভিটি স্টোরেজ',
                'activity-driver-database' => 'ডেটাবেস',
                'activity-driver-file' => 'লগ ফাইল',
                'logging' => 'লগিং চালু করুন',
                'logging-info' => 'ডিবাগিংয়ের জন্য এসএমএস অ্যাক্টিভিটি Laravel লগে লিখুন।',
                'log-successful' => 'সফল বার্তা লগ করুন',
                'log-failed' => 'ব্যর্থ বার্তা লগ করুন',
                'test-send' => 'টেস্ট এসএমএস পাঠান',
            ],

            'providers' => [
                'none' => 'কোনোটি নয়',
                'mimsms' => 'MimSMS',
                'revesms' => 'REVE SMS',
                'bulksmsbd' => 'BulkSMSBD',
                'alphasms' => 'Alpha SMS',
                'esms' => 'eSMS',
                'dhorola' => 'DhorolaSMS',
                'twilio' => 'Twilio',
                'nexmo' => 'Nexmo (Vonage)',
                'log' => 'Log (টেস্টিং)',
                'array' => 'Array (টেস্টিং)',
            ],

            'fields' => [
                'username' => 'ইউজারনেম',
                'api-key' => 'API কী',
                'api-secret' => 'API সিক্রেট',
                'api-token' => 'API টোকেন',
                'secret-key' => 'সিক্রেট কী',
                'client-id' => 'ক্লায়েন্ট আইডি',
                'sender-id' => 'সেন্ডার আইডি',
                'campaign-id' => 'ক্যাম্পেইন আইডি',
                'base-uri' => 'বেস URL',
                'balance-uri' => 'ব্যালেন্স URL',
                'account-sid' => 'অ্যাকাউন্ট SID',
                'auth-token' => 'অথ টোকেন',
                'from' => 'প্রেরক / সেন্ডার',
                'transaction-type' => 'ট্রান্স‍্যাকশন টাইপ',
                'transaction-transactional' => 'ট্রান্স‍্যাকশনাল',
                'transaction-promotional' => 'প্রোমোশনাল',
                'transaction-dynamic' => 'ডাইনামিক',
            ],

            'mimsms' => ['info' => 'MimSMS গেটওয়ের ক্রেডেনশিয়াল (mimsms.com)।'],
            'revesms' => ['info' => 'REVE SMS গেটওয়ের ক্রেডেনশিয়াল (revesms.com)।'],
            'bulksmsbd' => ['info' => 'BulkSMSBD গেটওয়ের ক্রেডেনশিয়াল (bulksmsbd.net)।'],
            'alphasms' => ['info' => 'Alpha SMS গেটওয়ের ক্রেডেনশিয়াল (sms.net.bd)।'],
            'esms' => ['info' => 'eSMS গেটওয়ের ক্রেডেনশিয়াল (esms.com.bd)।'],
            'dhorola' => ['info' => 'DhorolaSMS গেটওয়ের ক্রেডেনশিয়াল (dhorolasms.net)।'],
            'twilio' => ['info' => 'Twilio-এর ক্রেডেনশিয়াল (twilio.com)।'],
            'nexmo' => ['info' => 'Nexmo / Vonage-এর ক্রেডেনশিয়াল (vonage.com)।'],

            'test' => [
                'phone-placeholder' => 'ফোন নম্বর',
                'message-placeholder' => 'বার্তা',
                'default-message' => 'Bagisto Textify থেকে টেস্ট এসএমএস।',
                'send-button' => 'টেস্ট পাঠান',
                'sending' => 'পাঠানো হচ্ছে…',
                'info' => 'বর্তমানে সংরক্ষিত প্রোভাইডার দিয়ে একটি সত্যিকারের এসএমএস পাঠায়। টেস্টের আগে পরিবর্তন সংরক্ষণ করুন।',
                'success' => 'টেস্ট এসএমএস সফলভাবে পাঠানো হয়েছে।',
                'failed' => 'টেস্ট এসএমএস পাঠানো যায়নি: :error',
                'unknown-error' => 'অজানা ত্রুটি।',
                'disabled' => 'টেস্ট বার্তা পাঠানোর আগে এসএমএস গেটওয়ে চালু করে সংরক্ষণ করুন।',
            ],
        ],
    ],
];
