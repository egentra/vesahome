<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpVerificationMail extends Mailable
{
    use SerializesModels;

    public $otp;
    public $locale;

    public function __construct(string $otp, string $locale)
    {
        $this->otp = $otp;
        $this->locale = $locale;
    }

    public function build()
    {
        app()->setLocale($this->locale);

        return $this->subject(__('mail.otp_subject'))
            ->view('emails.otp-verification')
            ->with([
                'otp' => $this->otp
            ]);
    }
}
