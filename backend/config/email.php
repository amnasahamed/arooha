<?php
/**
 * Email Configuration - LOCAL DEVELOPMENT
 * Emails will be logged but not actually sent
 */

return [
    'method' => 'mail',  // Using PHP mail for local testing

    'smtp' => [
        'host' => 'localhost',
        'port' => 1025,
        'username' => '',
        'password' => '',
        'encryption' => '',
        'from_email' => 'test@aroohaleisure.com',
        'from_name' => 'Arooha Leisure [LOCAL]'
    ],

    'notifications' => [
        'contact_form' => 'test@aroohaleisure.com',
        'newsletter' => 'test@aroohaleisure.com',
        'bookings' => 'test@aroohaleisure.com'
    ]
];
