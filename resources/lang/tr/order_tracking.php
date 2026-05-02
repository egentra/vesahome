<?php

return [
    'errors' => [
        'order_not_found' => 'Sipariş numarası bulunamadı.',
        'send_code_failed' => 'Doğrulama kodu gönderilirken bir sorun oluştu. Lütfen tekrar deneyin.',
        'session_not_found' => 'Doğrulama süreci bulunamadı. Lütfen sipariş numaranızı tekrar girin.',
        'code_expired' => 'Doğrulama kodunun süresi doldu. Lütfen yeniden kod isteyin.',
        'too_many_attempts' => 'Çok fazla hatalı deneme yapıldı. Lütfen tekrar başlatın.',
        'invalid_code' => 'Doğrulama kodu hatalı.',
    ],

    'success' => [
        'code_sent' => 'Doğrulama kodu e-posta adresinize gönderildi.',
    ],

    'mail' => [
        'subject' => 'Sipariş Sorgulama Doğrulama Kodu',
        'heading' => 'Sipariş Takibi Güvenlik Doğrulaması',
        'intro' => 'Sipariş bilgilerinizi güvenli şekilde görüntülemek için aşağıdaki doğrulama kodunu kullanın.',
        'code_label' => 'Doğrulama Kodunuz',
        'expire' => 'Bu kod 10 dakika boyunca geçerlidir.',
        'help' => 'Güvenliğiniz için bu kodu kimseyle paylaşmayın.',
        'ignore' => 'Eğer bu işlemi siz başlatmadıysanız bu e-postayı dikkate almayın.',
        'body' => "Merhaba,\n\nSipariş sorgulama doğrulama kodunuz: :code\n\nKod 10 dakika boyunca geçerlidir.\n\nEğer bu işlemi siz yapmadıysanız bu e-postayı dikkate almayınız.",
    ],
];
