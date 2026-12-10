<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'name_kanji',
        'name_kana',
        'email',
        'password',
        'company_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // 所属会社
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    // 出品商品
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // 購入履歴
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    // いいね
    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }
        // 出品商品を商品番号の昇順で取得
        public function getMyProducts()
        {
            return $this->products()
                ->orderBy('id', 'asc')
                ->get();
        }
    
        // 購入履歴を購入番号の昇順で取得
        public function getPurchaseHistory()
        {
            return $this->sales()
                ->with('product')
                ->orderBy('id', 'asc')
                ->get();
        }
        
        // 新規ユーザを登録
        public static function createUser(array $userData): User
        {
            return self::create($userData);
        }

        // アカウント情報を更新
        public function updateAccount(array $accountData): bool
        {
            return $this->update($accountData);
        }
}