<?php

namespace App\Models\Backend\Measurement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Roll extends Model
{
    use HasFactory, SoftDeletes;

    // Tablo adı
    protected $table = 'rolls';

    // Doldurulabilir alanlar
    protected $fillable = [
        'name',      // opsiyonel, e.g. "80XRulo"
        'label',     // opsiyonel gösterim alanı
        'width_cm',  // en (cm)
        'slug',
        'order',
        'is_active',
    ];

    // Tip dönüşümleri
    protected $casts = [
        'width_cm'  => 'decimal:2',
        'order'     => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Boot: creating / updating olaylarında otomatik doldurma
     * - Eğer admin name/label/slug boş bırakırsa otomatik atama yapar.
     */
    protected static function booted()
    {
        static::creating(function (self $model) {
            // Eğer width_cm verilmişse, otomatik name/label oluştur (admin farklı verirse korunur)
            if (empty($model->name) && isset($model->width_cm) && $model->width_cm > 0) {
                $model->name = static::formatLabelFromWidth($model->width_cm);
            }

            if (empty($model->label) && isset($model->width_cm) && $model->width_cm > 0) {
                $model->label = static::formatLabelFromWidth($model->width_cm);
            }

            // Slug yoksa benzersiz şekilde üret
            if (empty($model->slug)) {
                $base = $model->name ?? ($model->width_cm ? static::formatLabelFromWidth($model->width_cm) : 'roll');
                $model->slug = static::generateUniqueSlug($base);
            }
        });

        static::updating(function (self $model) {
            // Güncellemede de benzer davranış
            if (empty($model->name) && isset($model->width_cm) && $model->width_cm > 0) {
                $model->name = static::formatLabelFromWidth($model->width_cm);
            }

            if (empty($model->label) && isset($model->width_cm) && $model->width_cm > 0) {
                $model->label = static::formatLabelFromWidth($model->width_cm);
            }

            if (empty($model->slug)) {
                $base = $model->name ?? ($model->width_cm ? static::formatLabelFromWidth($model->width_cm) : 'roll');
                $model->slug = static::generateUniqueSlug($base, $model->id);
            }
        });
    }

    /**
     * Basit yardımcı: width_cm'den "80XRulo" formatı döner.
     */
    protected static function formatLabelFromWidth($widthCm): string
    {
        // widthCm decimal gelebilir; istemiyorsan ondalık kısmı kaldırıyoruz
        $clean = rtrim(rtrim(number_format((float)$widthCm, 2, '.', ''), '0'), '.');
        return $clean . 'XRulo';
    }

    /**
     * Accessor: label alanı boşsa dinamik olarak width'e göre göster.
     */
    public function getDisplayLabelAttribute(): ?string
    {
        if (!empty($this->attributes['label'])) {
            return $this->attributes['label'];
        }

        if (!empty($this->attributes['width_cm'])) {
            return static::formatLabelFromWidth($this->attributes['width_cm']);
        }

        return null;
    }

    /**
     * Benzersiz slug üretici. withTrashed kontrolü ile daha sağlam.
     *
     * @param string $base
     * @param int|null $ignoreId
     * @return string
     */
    protected static function generateUniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($base);
        $slug = $baseSlug ?: 'roll';
        $i = 1;

        while (static::withTrashed()
            ->when($ignoreId, fn($q) => $q->where('id', '<>', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        return $slug;
    }
}
