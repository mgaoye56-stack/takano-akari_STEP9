<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\Auth;

class MyPageController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $products = Product::where('user_id', $user->id)
            ->orderBy('id', 'asc')
            ->get();

            $purchases = Sale::where('user_id', $user->id)
            ->with('product')
            ->orderBy('id', 'asc')
            ->get();
        
        return view('mypage', compact('user', 'products', 'purchases'));
    }
}