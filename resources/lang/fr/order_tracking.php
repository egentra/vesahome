<?php

return [
    'errors' => [
        'order_not_found' => 'Numéro de commande introuvable.',
        'send_code_failed' => "Un problème est survenu lors de l'envoi du code de vérification. Veuillez réessayer.",
        'session_not_found' => 'Session de vérification introuvable. Veuillez saisir à nouveau votre numéro de commande.',
        'code_expired' => 'Le code de vérification a expiré. Veuillez demander un nouveau code.',
        'too_many_attempts' => "Trop de tentatives échouées. Veuillez recommencer.",
        'invalid_code' => 'Le code de vérification est invalide.',
    ],

    'success' => [
        'code_sent' => 'Le code de vérification a été envoyé à votre adresse e-mail.',
    ],

    'mail' => [
        'subject' => 'Code de vérification du suivi de commande',
        'heading' => 'Vérification sécurisée de la commande',
        'intro' => 'Utilisez le code de vérification ci-dessous pour consulter vos informations de commande en toute sécurité.',
        'code_label' => 'Votre code de vérification',
        'expire' => 'Ce code est valable pendant 10 minutes.',
        'help' => 'Pour votre sécurité, ne partagez ce code avec personne.',
        'ignore' => "Si vous n'êtes pas à l'origine de cette vérification, veuillez ignorer cet e-mail.",
        'body' => "Bonjour,\n\nVotre code de vérification pour le suivi de commande est : :code\n\nCe code est valable pendant 10 minutes.\n\nSi vous n'avez pas demandé ce code, veuillez ignorer cet e-mail.",
    ],
];
