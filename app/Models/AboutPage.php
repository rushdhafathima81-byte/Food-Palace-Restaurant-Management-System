<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{
    protected $table = 'about_pages';

    protected $fillable = [

        'name1',
        'name2',
        'image',
        'description',
        'status',
    ];

    public function getImage()
        {
            if (!empty($this->image) && file_exists(public_path('images/' . $this->image))) {
                return asset('images/' . $this->image);
            }

            return "";
        }
}
