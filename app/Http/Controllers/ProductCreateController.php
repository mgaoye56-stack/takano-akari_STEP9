<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductCreateController extends Controller
{
    public function create()
    {
        return view('product_create');
    }
}