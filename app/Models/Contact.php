<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'name',
        'email',
        'message',
    ];

    // お問い合わせ内容を登録
    public static function createContact(array $contactData): Contact
    {
        return self::create($contactData);
    }
}