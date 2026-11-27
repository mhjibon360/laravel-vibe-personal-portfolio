<?php

namespace App\Models;

use Database\Factories\HeroTypewriterFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\Attributes\Sluggable;

#[Fillable(['text', 'slug', 'status'])]
#[Sluggable(from: 'text', to: 'slug', onUpdate: false)]
class HeroTypewriter extends Model
{
    /** @use HasFactory<HeroTypewriterFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }
}
