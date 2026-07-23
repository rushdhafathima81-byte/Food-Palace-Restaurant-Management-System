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
        'title_line_2',
        'title_line_3',
        'title_line_4',
        'description',
        'button_text',
        'button_link',
        'hero_image',
        'status',
    ];

     public function getImage()
        {
            if (!empty($this->hero_image) && file_exists(public_path('images/' . $this->hero_image))) {
                return asset('images/' . $this->hero_image);
            }

            return "";
        }
    
}