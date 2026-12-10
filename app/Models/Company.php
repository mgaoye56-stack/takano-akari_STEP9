<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'company_name',
    ];

    // 会社に所属するユーザ
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // 会社に所属する商品
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // 会社IDの昇順で取得
    public static function getAllCompanies()
    {
    return self::orderBy('id', 'asc')->get();
    }
}
