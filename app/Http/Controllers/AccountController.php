<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AccountController extends Controller
{
    public function edit()
    {
        $user = auth()->user();

        return view('account_edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'username' => 'required',
            'kana' => 'required',
        ]);

        $user->update($request->only([
            'name',
            'email',
            'username',
            'kana',
        ]));

        return redirect('/mypage')
            ->with('success', 'アカウント情報を更新しました。');
    }
}