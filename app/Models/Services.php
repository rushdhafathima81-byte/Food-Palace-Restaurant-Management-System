<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Services extends Model
{
    protected $fillable = [
        'service_image',
        'name',
        'description',
        'status',
    ];

    public function getImage()
        {
            if (!empty($this->service_image) && file_exists(public_path('images/' . $this->service_image))) {
                return asset('images/' . $this->service_image);
            }

            return "";
        }
}
