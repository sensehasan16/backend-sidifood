<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
{

    protected $table = 'food'; 

    protected $fillable = [
        'name', 'barcode', 'category', 'image', 'image_url', 'is_healthy',
        'calories', 'carbohydrate', 'protein', 'fat',
        'fiber', 'sugar', 'sodium', 'vitamins', 'minerals', 'notes',
    ];

    protected $casts = [
        'is_healthy'   => 'boolean',
        'calories'     => 'float',
        'carbohydrate' => 'float',
        'protein'      => 'float',
        'fat'          => 'float',
        'fiber'        => 'float',
        'sugar'        => 'float',
        'sodium'       => 'float',
    ];
}