<?php

return [
    'errors' => [
        'order_not_found' => "Numero d'ordine non trovato.",
        'send_code_failed' => "Si è verificato un problema durante l'invio del codice di verifica. Riprova.",
        'session_not_found' => "Sessione di verifica non trovata. Inserisci nuovamente il numero d'ordine.",
        'code_expired' => 'Il codice di verifica è scaduto. Richiedi un nuovo codice.',
        'too_many_attempts' => 'Troppi tentativi non riusciti. Per favore, ricomincia.',
        'invalid_code' => 'Il codice di verifica non è valido.',
    ],

    'success' => [
        'code_sent' => 'Il codice di verifica è stato inviato al tuo indirizzo e-mail.',
    ],

    'mail' => [
        'subject' => "Codice di verifica per il tracciamento dell'ordine",
        'heading' => 'Verifica sicura dell’ordine',
        'intro' => "Usa il codice di verifica qui sotto per visualizzare in modo sicuro i dettagli del tuo ordine.",
        'code_label' => 'Il tuo codice di verifica',
        'expire' => 'Questo codice è valido per 10 minuti.',
        'help' => 'Per la tua sicurezza, non condividere questo codice con nessuno.',
        'ignore' => 'Se non hai richiesto questa verifica, ignora questa e-mail.',
        'body' => "Ciao,\n\nIl tuo codice di verifica per il tracciamento dell'ordine è: :code\n\nQuesto codice è valido per 10 minuti.\n\nSe non hai richiesto questo codice, ignora questa e-mail.",
    ],
];
