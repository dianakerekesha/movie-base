<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory as FactoriesHasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Movie extends Model
{
    use FactoriesHasFactory;

    protected $fillable = [
        'status',
        'title_uk',
        'title_en',
        'description_uk',
        'description_en',
        'poster',
        'youtube_video_id',
        'release_year',
        'view_start_at',
        'view_end_at',
    ];

    protected $casts = [
        'release_year' => 'integer',
        'view_start_at' => 'datetime',
        'view_end_at' => 'datetime',
    ];

    //Relationships

    public function screenshots(): HasMany
    {
        return $this->hasMany(MovieScreenshot::class);
    }

    public function people(): BelongsToMany
    {
       return $this->belongsToMany(Person::class, 'movie_person')
                   ->withPivot('role')
                   ->withTimestamps();
    }

    public function directors(): BelongsToMany
    {
        return $this->people()->wherePivot('role', 'director');
    }

    public function screenwriters(): BelongsToMany
    {
        return $this->people()->wherePivot('role', 'screenwriter');
    }

    public function actors(): BelongsToMany
    {
        return $this->people()->wherePivot('role', 'actor');
    }

    public function composers(): BelongsToMany
    {
        return $this->people()->wherePivot('role', 'composer');
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    /**
     *  Check if video can be show based on view dates
     */
    public function getCanShowVideoAttribute() : bool
    {
        if (!$this->view_start_at || !$this->view_end_at) {
            return false;
        }

        return now()->between($this->view_start_at, $this->view_end_at);
    }

    public function scopeVisible($query)
    {
        return $query->where('status', 'show');
    }

}
