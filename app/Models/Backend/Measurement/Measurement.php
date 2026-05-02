<?php

namespace App\Models\Backend\Measurement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class Measurement extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'measurements';

    protected $fillable = [
        'name',
        'width_cm',
        'height_cm',
        'slug',
        'order',
        'is_active',
        // width_in,height_in,area_m2 are created in DB for MySQL or filled by the model for other drivers
        'width_in',
        'height_in',
        'area_m2',
    ];

    protected $casts = [
        'width_cm'  => 'decimal:2',
        'height_cm' => 'decimal:2',
        'width_in'  => 'decimal:2',
        'height_in' => 'decimal:2',
        'area_m2'   => 'decimal:4',
        'order'     => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Booted: slug üretimi ve (DB desteklemiyorsa) türetilmiş alanların hesaplanması.
     */
    protected static function booted()
    {
        // Slug üretimi ve benzersizlik
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $base = $model->name ?? ($model->width_cm . 'x' . $model->height_cm);
                $model->slug = static::generateUniqueSlug($base ?: 'measurement');
            }

            // Eğer DB driver MySQL değilse (veya generated columns yoksa) hesapla
            if (DB::getDriverName() !== 'mysql') {
                static::fillComputedValues($model);
            }
        });

        static::updating(function ($model) {
            // Eğer slug boşsa still generate (nadiren gerekebilir)
            if (empty($model->slug) && ($model->name || $model->width_cm || $model->height_cm)) {
                $base = $model->name ?? ($model->width_cm . 'x' . $model->height_cm);
                $model->slug = static::generateUniqueSlug($base ?: 'measurement');
            }

            if (DB::getDriverName() !== 'mysql') {
                static::fillComputedValues($model);
            }
        });

        // Model restore/delete gibi olaylarda ek temizleme gerekiyorsa buraya eklenebilir.
    }

    /**
     * Hesaplanan alanları (inç ve m2) doldurur.
     * width_cm, height_cm beklenir; boşsa 0 kabul edilir.
     */
    protected static function fillComputedValues(self $model): void
    {
        $widthCm = (float) ($model->width_cm ?? 0);
        $heightCm = (float) ($model->height_cm ?? 0);

        // 1 inç = 2.54 cm
        $widthIn = ($widthCm > 0) ? round($widthCm / 2.54, 2) : 0.00;
        $heightIn = ($heightCm > 0) ? round($heightCm / 2.54, 2) : 0.00;

        // m2 = (width_cm / 100) * (height_cm / 100)
        $areaM2 = ($widthCm > 0 && $heightCm > 0) ? round(($widthCm / 100) * ($heightCm / 100), 4) : 0.0000;

        $model->width_in = $widthIn;
        $model->height_in = $heightIn;
        $model->area_m2 = $areaM2;
    }

    /**
     * Kullanıcı/uygulama tarafından doğrudan sorgulandığında doğru (hesaplanmış) değeri döndüren accessors.
     * DB tarafı GENERATED sütunları varsa onlardan, yoksa stored alandan veya canlı hesaplamadan alır.
     */
    public function getWidthInAttribute($value)
    {
        if (!is_null($value) && $value !== '') {
            return (float) $value;
        }

        $w = (float) ($this->attributes['width_cm'] ?? 0);
        return $w > 0 ? round($w / 2.54, 2) : 0.00;
    }

    public function getHeightInAttribute($value)
    {
        if (!is_null($value) && $value !== '') {
            return (float) $value;
        }

        $h = (float) ($this->attributes['height_cm'] ?? 0);
        return $h > 0 ? round($h / 2.54, 2) : 0.00;
    }

    public function getAreaM2Attribute($value)
    {
        if (!is_null($value) && $value !== '') {
            return (float) $value;
        }

        $w = (float) ($this->attributes['width_cm'] ?? 0);
        $h = (float) ($this->attributes['height_cm'] ?? 0);
        return ($w > 0 && $h > 0) ? round(($w / 100) * ($h / 100), 4) : 0.0000;
    }

    /**
     * Basit yardımcı: benzersiz slug üretimi
     */
    protected static function generateUniqueSlug(string $base): string
    {
        $baseSlug = Str::slug($base);
        $slug = $baseSlug ?: 'measurement';
        $i = 1;

        while (static::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        return $slug;
    }
}
