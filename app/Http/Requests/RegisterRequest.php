<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    // 登録処理を許可する
    public function authorize(): bool
    {
        return true;
    }

    // 入力チェックのルール
    public function rules(): array
    {
        return [
            // ユーザ名：必須・全角
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[^\x00-\x7F\x{FF61}-\x{FF9F}]+$/u',
            ],

            // 名前（漢字）：必須・全角
            'name_kanji' => [
                'required',
                'string',
                'max:255',
                'regex:/^[^\x00-\x7F\x{FF61}-\x{FF9F}]+$/u',
            ],

            // 名前（カナ）：必須・全角
            'name_kana' => [
                'required',
                'string',
                'max:255',
                'regex:/^[^\x00-\x7F\x{FF61}-\x{FF9F}]+$/u',
            ],

            // メールアドレス：必須・半角
            'email' => [
                'required',
                'email',
                'max:255',
                'regex:/^[\x00-\x7F]+$/',
                'unique:users,email',
            ],

            // パスワード：必須・半角
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^[\x21-\x7E]+$/',
                'confirmed',
            ],

            // パスワード確認用：必須
            'password_confirmation' => [
                'required',
                'string',
                'regex:/^[\x21-\x7E]+$/',
            ],
        ];
    }
}
