<?php

namespace App\Models\Frontend\Collections;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use App\Models\Backend\Measurement\Roll;
use App\Models\Backend\Measurement\Measurement;

class CollectionSize extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'collection_sizes';

    protected $fillable = [
        'collection_id',
        'type', // 'roll' | 'measurement' | 'custom'
        'roll_id',
        'measurement_id',
        'width_cm',
        'height_cm',
        'label',
        'order',
        'is_active',
    ];

    protected $casts = [
        'collection_id'  => 'integer',
        'roll_id'        => 'integer',
        'measurement_id' => 'integer',
        'width_cm'       => 'decimal:2',
        'height_cm'      => 'decimal:2',
        'order'          => 'integer',
        'is_active'      => 'boolean',
    ];

    protected $appends = ['display_label'];

    /**
     * İlişkiler
     */
    public function collection()
    {
        return $this->belongsTo(Collection::class, 'collection_id');
    }

    public function roll()
    {
        return $this->belongsTo(Roll::class, 'roll_id');
    }

    public function measurement()
    {
        return $this->belongsTo(Measurement::class, 'measurement_id');
    }

    /**
     * display_label accessor:
     * - label varsa döner
     * - tip roll ise bağlı roll'un display_label'ını döner
     * - tip measurement ise measurement için mantıklı bir gösterim döner (örn "120x180")
     * - tip custom ise widthxheight veya tek width gösterimi
     */
    public function getDisplayLabelAttribute(): ?string
    {
        if (!empty($this->attributes['label'])) {
            return $this->attributes['label'];
        }

        $type = $this->attributes['type'] ?? null;

        if ($type === 'roll' && $this->relationLoaded('roll') || $this->roll) {
            $r = $this->roll;
            // Roll model'de display_label accessor'i vardı (display_label)
            if ($r) {
                if (method_exists($r, 'getDisplayLabelAttribute')) {
                    return $r->display_label;
                }
                // fallback
                return ($r->name ?? ($r->width_cm ? (rtrim(rtrim(number_format((float)$r->width_cm,2,'.',''), '0'), '.') . 'XRulo') : null));
            }
        }

        if ($type === 'measurement' && ($this->relationLoaded('measurement') || $this->measurement)) {
            $m = $this->measurement;
            if ($m) {
                // measurement model'de display string yoksa widthxheight oluştur
                $w = $m->width_cm ?? null;
                $h = $m->height_cm ?? null;
                if ($w && $h) {
                    $ws = rtrim(rtrim(number_format((float)$w, 2, '.', ''), '0'), '.');
                    $hs = rtrim(rtrim(number_format((float)$h, 2, '.', ''), '0'), '.');
                    return "{$ws}x{$hs}";
                }
                if ($w) {
                    $ws = rtrim(rtrim(number_format((float)$w, 2, '.', ''), '0'), '.');
                    return "{$ws}cm";
                }
            }
        }

        // custom
        if ($type === 'custom') {
            $w = $this->width_cm ?? null;
            $h = $this->height_cm ?? null;
            if ($w && $h) {
                $ws = rtrim(rtrim(number_format((float)$w, 2, '.', ''), '0'), '.');
                $hs = rtrim(rtrim(number_format((float)$h, 2, '.', ''), '0'), '.');
                return "{$ws}x{$hs}";
            }
            if ($w) {
                $ws = rtrim(rtrim(number_format((float)$w, 2, '.', ''), '0'), '.');
                return "{$ws}cm";
            }
        }

        // fallback: tip + id
        $t = $this->attributes['type'] ?? 'size';
        return Str::title($t);
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }
}
