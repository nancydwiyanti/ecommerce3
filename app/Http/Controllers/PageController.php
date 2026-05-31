<?php

namespace App\Http\Controllers;

use App\Models\Product;

class PageController extends Controller
{
    public function home()
    {
        $products = Product::latest()->take(8)->get();

        return view('home', compact('products'));
    }

    public function products()
    {
        $products = Product::paginate(12);

        return view('shop', compact('products'));
    }

    public function detail(int $id)
    {
        $product = Product::findOrFail($id);

        return view('detail', compact('product'));
    }

    public function promo()
    {
         return view('promo');
    }

    public function tentang()
    {
        return view('tentang');
    }
}