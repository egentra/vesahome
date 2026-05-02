<?php

namespace App\Models\Frontend\Products;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductComment extends Model
{
    use HasFactory;

    protected $table = 'product_comments';

    protected $fillable = [
        'product_detail_id',
        'user_id',
        'rating',
        'comment',
        'approved',
    ];

    protected $casts = [
        'approved' => 'boolean',
        'rating' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | İlişkiler
    |--------------------------------------------------------------------------
    */

    public function productDetail()
    {
        return $this->belongsTo(ProductDetail::class, 'product_detail_id');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scope'lar
    |--------------------------------------------------------------------------
    */

    public function scopeApproved($query)
    {
        return $query->where('approved', true);
    }

    public function scopePending($query)
    {
        return $query->where('approved', false);
    }

    /*
    |--------------------------------------------------------------------------
    | Yardımcılar
    |--------------------------------------------------------------------------
    */

    public function getMaskedUserName(): string
    {
        if (!$this->user) {
            return 'Misafir Kullanıcı';
        }

        $name = $this->user->name ?? 'Kullanıcı';
        // örnek: "Ertem Göçmez" → "E*** G***"
        return preg_replace('/(\S)\S*/u', '$1***', $name);
    }
}
