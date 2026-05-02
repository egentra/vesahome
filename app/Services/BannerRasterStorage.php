<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BannerRasterStorage
{
    private const MAX_BYTES = 2097152;

    private const ALLOWED_MIMES = [
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/jpeg' => 'jpg',
    ];

    private const MAX_DIMENSION = 4096;

    public function store(UploadedFile $file, string $inputName, string $disk = 'public', string $directory = 'uploads/banners'): string
    {
        if ($file->getSize() > self::MAX_BYTES) {
            throw ValidationException::withMessages([
                $inputName => ['Dosya en fazla 2 MB olabilir.'],
            ]);
        }

        $path = $file->getRealPath();
        if ($path === false || ! is_readable($path)) {
            throw ValidationException::withMessages([
                $inputName => ['Dosya okunamadı.'],
            ]);
        }

        $finfoMime = (new \finfo(FILEINFO_MIME_TYPE))->file($path);
        if ($finfoMime === false || ! isset(self::ALLOWED_MIMES[$finfoMime])) {
            throw ValidationException::withMessages([
                $inputName => ['Yalnızca PNG, WebP veya JPG/JPEG yükleyin.'],
            ]);
        }

        if ($file->getMimeType() !== $finfoMime) {
            throw ValidationException::withMessages([
                $inputName => ['Dosya türü doğrulanamadı.'],
            ]);
        }

        $info = @getimagesize($path);
        if ($info === false) {
            throw ValidationException::withMessages([
                $inputName => ['Görsel bozuk veya desteklenmiyor.'],
            ]);
        }

        [$w, $h] = $info;
        if ($w > self::MAX_DIMENSION || $h > self::MAX_DIMENSION) {
            throw ValidationException::withMessages([
                $inputName => ['Görsel boyutu en fazla 4096 px olabilir.'],
            ]);
        }

        $ext = self::ALLOWED_MIMES[$finfoMime];
        $name = trim($directory, '/').'/'.Str::uuid()->toString().'.'.$ext;

        $raw = file_get_contents($path);
        if ($raw === false) {
            throw ValidationException::withMessages([
                $inputName => ['Dosya okunamadı.'],
            ]);
        }

        Storage::disk($disk)->put($name, $raw);

        return $name;
    }
}
