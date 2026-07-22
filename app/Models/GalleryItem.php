<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class GalleryItem extends Model
{
    use HasTranslations;

    protected $table = 'gallery';

    protected $fillable = ['title', 'image', 'category', 'order'];

    public array $translatable = ['title'];

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
}
