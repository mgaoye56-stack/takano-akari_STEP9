<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAccountRequest;

class AccountController extends Controller
{
    // アカウント編集画面
    public function edit()
    {
        $user = auth()->user();

        return view('account_edit', compact('user'));
    }

    // アカウント更新処理
    public function update(UpdateAccountRequest $request)
    {
    $user = auth()->user();

    // バリデーション済みのデータを取得
    $validated = $request->validated();

    $user->updateAccount($validated);

    return redirect('/mypage')
        ->with('success', 'アカウント情報を更新しました。');
    }
}