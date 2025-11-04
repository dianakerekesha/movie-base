<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Person extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'name_uk',
        'name_en',
        'photo',
    ];

    public function movies(): BelongsToMany
    {
      return $this->belongsToMany(Movie::class, 'movie_person')
                ->withPivot('role')
                ->withTimestamps();
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeDirectors($query)
    {
        return $query->where('type', 'director');
    }

    public function scopeActors($query)
    {
        return $query->where('type', 'actor');
    }
}
