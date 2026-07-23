<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contactpage extends Model
{
    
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
}

