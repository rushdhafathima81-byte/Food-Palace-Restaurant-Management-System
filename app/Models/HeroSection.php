<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    use HasFactory;
    protected $table = 'hero_sections';

    protected $fillable = [
        'sub_title',
        'title_line_1',
        'description',
        'button_text',
        'button_link',
        'hero_image',
        'status',
    ];
    
}