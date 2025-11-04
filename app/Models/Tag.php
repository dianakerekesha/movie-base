<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Str;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_uk',
        'name_en',
        'slug',
    ];

    public function movies(): MorphToMany
    {
        return $this->morphedByMany(Movie::class, 'taggable');
    }

    public function people(): MorphToMany
    {
        return $this->morphedByMany(Person::class, 'taggable');
    }

    /**
     * Get total usage count across all related models
     */
    public function getUsageCountAttribute(): int
    {
        return $this->movies()->count() + $this->people()->count();
    }

    /**
     * Auto-generate slug from name_en or name_uk
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($tag) {
            if (empty($tag->slug)) {
                $tag->slug = Str::slug($tag->name_en ?: $tag->name_uk);
            }
        });
    }
}
