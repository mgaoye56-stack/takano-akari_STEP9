<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
public function store(Request $request)
{
    $request->validate([
        'username' => 'required',
        'email' => 'required|email|unique:users,email',
        'name' => 'required',
        'kana' => 'required',
        'password' => 'required|min:8|confirmed',
    ]);

    User::create([
        'username' => $request->username,
        'email' => $request->email,
        'name' => $request->name,
        'kana' => $request->kana,
        'password' => Hash::make($request->password),
    ]);

    return redirect('/login')
        ->with('success', '新規登録が完了しました。');
}
}

