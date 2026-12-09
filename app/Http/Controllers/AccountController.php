<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountController extends Controller
{
    // アカウント編集画面
    public function edit()
    {
        $user = auth()->user();

        return view('account_edit', compact('user'));
    }

    // アカウント更新処理
    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name_kanji' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'name_kana' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update($validated);

        return redirect('/mypage')
            ->with('success', 'アカウント情報を更新しました。');
    }
}