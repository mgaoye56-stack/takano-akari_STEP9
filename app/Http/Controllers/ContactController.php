<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // 入力内容をチェック
        $validator = Validator::make($request->all(),[
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'message' => 'required|string',
        ], [
            'name.required' => '名前を入力してください。',
            'name.max' => '名前は255文字以内で入力してください。',
            'email.required' => 'メールアドレスを入力してください。',
            'email.email' => '正しいメールアドレスを入力してください。',
            'email.max' => 'メールアドレスは255文字以内で入力してください。',
            'message.required' => 'お問い合わせ内容を入力してください。',
        ]);

        // 入力エラーがある場合
        if ($validator->fails()) {
            return redirect('/contact')
            ->withErrors($validator)
            ->withInput();
        }

        // お問い合わせ内容を保存
        Contact::create($validator->validated());

        // 完了メッセージを表示
        return redirect('/contact')->with('success', 'お問い合わせを受け付けました。');
    }
}
