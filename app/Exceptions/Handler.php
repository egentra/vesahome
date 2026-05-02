<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Log;

class Handler extends ExceptionHandler
{
    /**
     * Kaydedilmeyecek exception türleri.
     */
    protected $dontReport = [];

    /**
     * Raporlama veya loglama.
     */
    public function report(Throwable $e): void
    {
        // Önce Laravel’in normal raporlama mekanizmasını çalıştır
        parent::report($e);

        // Sonra kendi log’umuzu ekle
        Log::debug('--- Exception Debug ---', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => collect($e->getTrace())->take(5)->toArray(),
        ]);
    }
}
