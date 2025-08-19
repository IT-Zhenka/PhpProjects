<?php

namespace App\Http\Controllers;

abstract class Controller
{
    // Пример контроллера
    public function index()
    {
        $products = \App\Models\Product::latest()->limit(8)->get();
        return view('home', compact('products')); // или ['products' => $products]
    }

}
