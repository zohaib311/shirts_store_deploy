<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Shirt;

class ShopController extends Controller
{
    public function getShirtsShop()
    {
        $shirtsData = Shirt::query()->latest()->paginate(12);
        return view('pages.shop.shop', compact('shirtsData'));
    }

    public function getCartPage()
    {
        return view('pages.cart.cart');
    }
}
