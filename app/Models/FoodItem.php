<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoodItem extends Model
{
    //
    use HasFactory;
    protected $fillable = [
         'category_id',
        'kitchen_id',
        'name',
        'description',
        'price',
        'image_url',
        'preparation_time',
        'availability',
        'status',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function kitchen()
    {
        return $this->belongsTo(Kitchen::class);
    }
}
