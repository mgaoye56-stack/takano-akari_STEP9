<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

// 新規ユーザ登録
class RegisterController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_kanji' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'name_kana' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'company_id' => 'nullable|exists:companies,id',
        ]);

        User::create($validated);

        return redirect('/login')
            ->with('success', '新規登録が完了しました。');
    }
}