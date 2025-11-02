<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Studio extends Model
{
    protected $table = 'studios';

    protected $fillable = [
        'studio_name',
    ];

    public function animeMovies(): HasMany
    {
        return $this->hasMany(AnimeMovie::class);
    }

    use HasFactory;
}

