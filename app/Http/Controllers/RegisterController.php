<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\User;

// 新規ユーザ登録
class RegisterController extends Controller
{
    public function store(RegisterRequest $request)
    {
        // 入力チェック済みのデータを取得
        $validated = $request->validated();

        // ユーザ情報を保存
        User::createUser([
            'name' => $validated['name'],
            'name_kanji' => $validated['name_kanji'],
            'name_kana' => $validated['name_kana'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        // 登録完了後、ログイン画面へ
        return redirect('/login')
            ->with('success', '新規登録が完了しました。');
    }
}