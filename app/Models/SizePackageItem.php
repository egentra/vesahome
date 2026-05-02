<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SizePackageItem extends Model
{
    protected $fillable = [
        'size_package_id',
        'sale_type',
        'label',
        'width_cm',
        'height_cm',
        'sort_order',
    ];

    public function sizePackage(): BelongsTo
    {
        return $this->belongsTo(SizePackage::class);
    }
}

