<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contactpage extends Model
{
    
        protected $table = 'contactpages';

       protected $fillable = [
        'title',
        'description',
        'contact_image',

        //company details
         'location',
         'street',
         'call',
         'mobilenum',
         'email',
         'eadrress',];
    //      'facebook',
    //      'instagram',
    //      'whatsapp',
    //      'twitter',
    // ];

    public function getImage()
        {
            if (!empty($this->contact_image) && file_exists(public_path('images/' . $this->contact_image))) {
                return asset('images/' . $this->contact_image);
            }

            return "";
        }
}

