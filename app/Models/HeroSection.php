<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    protected $table = 'hero_sections';

    protected $fillable = [
        'sub_title',
        'title_line_1',
        'title_line_2',
        'title_line_3',
        'description',
        'button_text',
        'button_link',
        'hero_image',
        'status',
    ];
}