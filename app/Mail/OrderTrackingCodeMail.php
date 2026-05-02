<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderTrackingCodeMail extends Mailable
{
    use SerializesModels;

    public string $code;
    public string $mailLocale;

    public function __construct(string $code, string $locale)
    {
        $this->code = $code;
        $this->mailLocale = $locale;
    }

    public function build()
    {
        app()->setLocale($this->mailLocale);

        return $this->subject(__('order_tracking.mail.subject'))
            ->view('emails.order-tracking-verification')
            ->with([
                'code' => $this->code,
                'locale' => $this->mailLocale,
            ]);
    }
}
