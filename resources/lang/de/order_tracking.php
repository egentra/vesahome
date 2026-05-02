<?php

return [
    'errors' => [
        'order_not_found' => 'Bestellnummer wurde nicht gefunden.',
        'send_code_failed' => 'Beim Senden des Verifizierungscodes ist ein Problem aufgetreten. Bitte versuchen Sie es erneut.',
        'session_not_found' => 'Verifizierungssitzung wurde nicht gefunden. Bitte geben Sie Ihre Bestellnummer erneut ein.',
        'code_expired' => 'Der Verifizierungscode ist abgelaufen. Bitte fordern Sie einen neuen Code an.',
        'too_many_attempts' => 'Zu viele fehlgeschlagene Versuche. Bitte starten Sie erneut.',
        'invalid_code' => 'Der Verifizierungscode ist ungültig.',
    ],

    'success' => [
        'code_sent' => 'Der Verifizierungscode wurde an Ihre E-Mail-Adresse gesendet.',
    ],

    'mail' => [
        'subject' => 'Verifizierungscode für die Bestellverfolgung',
        'heading' => 'Sichere Bestellverifizierung',
        'intro' => 'Verwenden Sie den folgenden Verifizierungscode, um Ihre Bestelldaten sicher anzuzeigen.',
        'code_label' => 'Ihr Verifizierungscode',
        'expire' => 'Dieser Code ist 10 Minuten gültig.',
        'help' => 'Teilen Sie diesen Code aus Sicherheitsgründen mit niemandem.',
        'ignore' => 'Falls Sie diese Verifizierung nicht angefordert haben, ignorieren Sie bitte diese E-Mail.',
        'body' => "Hallo,\n\nIhr Verifizierungscode für die Bestellverfolgung lautet: :code\n\nDieser Code ist 10 Minuten gültig.\n\nWenn Sie diese Anfrage nicht gestellt haben, ignorieren Sie bitte diese E-Mail.",
    ],
];
