<?php

namespace App\Models;

use Database\Factories\HomeHeroFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['bg_image', 'title', 'name', 'details', 'btn_text', 'btn_color', 'btn_link'])]
class HomeHero extends Model
{
    /** @use HasFactory<HomeHeroFactory> */
    use HasFactory;
}
