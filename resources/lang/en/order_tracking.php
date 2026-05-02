<?php

return [
    'errors' => [
        'order_not_found' => 'Order number not found.',
        'send_code_failed' => 'There was a problem sending the verification code. Please try again.',
        'session_not_found' => 'Verification session not found. Please enter your order number again.',
        'code_expired' => 'Verification code has expired. Please request a new code.',
        'too_many_attempts' => 'Too many failed attempts. Please start again.',
        'invalid_code' => 'The verification code is invalid.',
    ],

    'success' => [
        'code_sent' => 'Verification code has been sent to your email address.',
    ],

    'mail' => [
        'subject' => 'Order Tracking Verification Code',
        'heading' => 'Secure Order Verification',
        'intro' => 'Use the verification code below to securely view your order details.',
        'code_label' => 'Your Verification Code',
        'expire' => 'This code is valid for 10 minutes.',
        'help' => 'For your security, do not share this code with anyone.',
        'ignore' => 'If you did not request this verification, please ignore this email.',
        'body' => "Hello,\n\nYour order tracking verification code is: :code\n\nThis code is valid for 10 minutes.\n\nIf you did not request this, please ignore this email.",
    ],
];
