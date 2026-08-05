<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menuhero extends Model
{
    protected $fillable = [
        'sub_title',
        'title_line_1',
        'description',
        'menuhero_image',
        'status',
    ];

    public function getImage()
    {
        if ($this->menuhero_image) {
            return asset('dumy/' . $this->menuhero_image);
        } else {
            return asset('dumy/default.jpg');
        }
    }
}