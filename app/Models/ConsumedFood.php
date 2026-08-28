<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsumedFood extends Model
{
    protected $fillable = [
        'user_id', 'food_id', 'name', 'image_url',
        'calories', 'carbohydrate', 'protein', 'fat', 'fiber', 'sugar', 'sodium',
        'consumed_date',
    ];

    protected $casts = [
        'calories'      => 'float',
        'carbohydrate'  => 'float',
        'protein'       => 'float',
        'fat'           => 'float',
        'fiber'         => 'float',
        'sugar'         => 'float',
        'sodium'        => 'float',
        'consumed_date' => 'date',
    ];

    public function food()
    {
        return $this->belongsTo(Food::class);
    }
}