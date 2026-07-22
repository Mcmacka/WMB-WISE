<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Project extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'slug', 'title', 'description', 'client', 'location', 'category',
        'cover_image', 'started_at', 'completed_at', 'status', 'is_featured',
    ];

    public array $translatable = ['title', 'description'];

    protected $casts = [
        'started_at' => 'date',
        'completed_at' => 'date',
        'is_featured' => 'boolean',
    ];

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('order');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeCategory($query, ?string $category)
    {
        return $category ? $query->where('category', $category) : $query;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
