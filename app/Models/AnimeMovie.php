<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AnimeMovie extends Model
{
    protected $table = 'anime_movies';

    protected $fillable = [
        'name',
        'year',
        'active',
        'image',
        'user_id',
        'studio_id',
    ];

    public $timestamps = false;

    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_anime_movies');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    use HasFactory;
}

