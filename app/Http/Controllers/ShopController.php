<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;

class ShopController extends Controller
{
    public function home()
    {
        return view('home', [
            'featuredProducts' => Product::query()->latest()->take(6)->get(),
            'categories' => Category::query()->withCount('products')->get(),
        ]);
    }

    public function account()
    {
        return view('account.index', [
            'orders' => Order::query()->latest()->take(10)->get(),
        ]);
    }
}
