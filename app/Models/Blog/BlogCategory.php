<?php

namespace App\Models\Blog;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class BlogCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    // Slug otomatik üret
    protected static function booted()
    {
        static::creating(function ($cat) {
            if (empty($cat->slug)) {
                $cat->slug = Str::slug($cat->name);
            }
        });

        static::updating(function ($cat) {
            if ($cat->isDirty('name')) {
                $cat->slug = Str::slug($cat->name);
            }
        });
    }

    public function blogs()
    {
        return $this->hasMany(Blog::class, 'category_id')
            ->where('is_active', 1);
    }
}
