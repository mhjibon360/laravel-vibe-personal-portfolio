<?php

namespace App\Models;

use Database\Factories\SiteCaptionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'portfolio_title',
    'portfolio_desc',
    'skill_title',
    'skill_desc',
    'skill_img',
    'client_title',
    'client_desc',
    'blog_title',
    'blog_desc',
    'contact_title',
    'contact_desc',
    'status',
])]
class SiteCaption extends Model
{
    /** @use HasFactory<SiteCaptionFactory> */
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
