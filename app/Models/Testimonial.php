<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'customer_name',
        'location',
        'image',
        'review',
        'rating',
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