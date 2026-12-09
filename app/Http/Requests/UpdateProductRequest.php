<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    // リクエストを許可する
    public function authorize(): bool
    {
        return true;
    }

    // 入力チェックのルール
    public function rules(): array
    {
        return [
            'product_name' => 'required|string|max:255',
            'company_id' => 'required|exists:companies,id',
            'price' => 'required|integer|min:1',
            'stock' => 'required|integer|min:0',
            'description' => 'required|string|max:255',
            'img_path' => 'nullable|image',
        ];
    }
}