<?php

return [
    'errors' => [
        'order_not_found' => 'Numer zamówienia nie został znaleziony.',
        'send_code_failed' => 'Wystąpił problem z wysłaniem kodu weryfikacyjnego. Proszę spróbować ponownie.',
        'session_not_found' => 'Sesja weryfikacyjna nie została znaleziona. Proszę wprowadzić numer zamówienia ponownie.',
        'code_expired' => 'Kod weryfikacyjny wygasł. Proszę zażądać nowego kodu.',
        'too_many_attempts' => 'Zbyt wiele nieudanych prób. Proszę zacząć od nowa.',
        'invalid_code' => 'Kod weryfikacyjny jest nieprawidłowy.',
    ],

    'success' => [
        'code_sent' => 'Kod weryfikacyjny został wysłany na Twój adres e-mail.',
    ],

    'mail' => [
        'subject' => 'Kod weryfikacyjny śledzenia zamówienia',
        'heading' => 'Bezpieczna weryfikacja zamówienia',
        'intro' => 'Użyj poniższego kodu weryfikacyjnego, aby bezpiecznie wyświetlić szczegóły zamówienia.',
        'code_label' => 'Twój kod weryfikacyjny',
        'expire' => 'Ten kod jest ważny przez 10 minut.',
        'help' => 'Dla bezpieczeństwa nie udostępniaj tego kodu nikomu.',
        'ignore' => 'Jeśli nie prosiłeś o tę weryfikację, zignoruj tę wiadomość e-mail.',
        'body' => "Witaj,\n\nTwój kod weryfikacyjny do śledzenia zamówienia to: :code\n\nTen kod jest ważny przez 10 minut.\n\nJeśli nie żądałeś tego, zignoruj tę wiadomość.",
    ],
];
