<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopMenu extends Model
{
    protected $fillable = [


         'image',
         'title',
         'description',
         'price',
         'category',
         'is_active'

    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean'
    ];
}
