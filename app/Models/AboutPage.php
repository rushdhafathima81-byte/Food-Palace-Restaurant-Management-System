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
}
