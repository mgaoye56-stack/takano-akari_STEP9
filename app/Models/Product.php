<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name', 
        'description',
        'image',
        'price',
        'stock',
        'company',
        'user_id',
    ];

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }
}
