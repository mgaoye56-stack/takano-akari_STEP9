<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;

class ContactController extends Controller
{
    public function store(ContactRequest $request)
    {
        // 入力チェック済みの内容を取得
        $validated = $request->validated();

        // Modelを呼び出してお問い合わせを登録
        Contact::createContact($validated);

        // 商品一覧画面へ戻る
        return redirect('/')
            ->with('success', 'お問い合わせを受け付けました。');
    }
}