<?php

return [
    'errors' => [
        'order_not_found' => 'No se encontró el número de pedido.',
        'send_code_failed' => 'Hubo un problema al enviar el código de verificación. Inténtalo de nuevo.',
        'session_not_found' => 'No se encontró la sesión de verificación. Vuelve a introducir tu número de pedido.',
        'code_expired' => 'El código de verificación ha expirado. Solicita un nuevo código.',
        'too_many_attempts' => 'Demasiados intentos fallidos. Por favor, empieza de nuevo.',
        'invalid_code' => 'El código de verificación no es válido.',
    ],

    'success' => [
        'code_sent' => 'El código de verificación se ha enviado a tu correo electrónico.',
    ],

    'mail' => [
        'subject' => 'Código de verificación de seguimiento de pedido',
        'heading' => 'Verificación segura del pedido',
        'intro' => 'Usa el siguiente código de verificación para ver los detalles de tu pedido de forma segura.',
        'code_label' => 'Tu código de verificación',
        'expire' => 'Este código es válido durante 10 minutos.',
        'help' => 'Por tu seguridad, no compartas este código con nadie.',
        'ignore' => 'Si no solicitaste esta verificación, ignora este correo electrónico.',
        'body' => "Hola,\n\nTu código de verificación para el seguimiento del pedido es: :code\n\nEste código es válido durante 10 minutos.\n\nSi no solicitaste este código, ignora este correo electrónico.",
    ],
];
