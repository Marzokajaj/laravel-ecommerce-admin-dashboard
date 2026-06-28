<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;

class IndexController extends Controller
{
    public function index()
    {
        $categoriesCount = Category::count();
        $productsCount = Product::count();
        $productImagesCount = ProductImage::count();
        $discountedProductsCount = Product::whereNotNull('discount_price')
            ->where('discount_price', '>', 0)
            ->count();

        return view('dashboard.index', compact(
            'categoriesCount',
            'productsCount',
            'productImagesCount',
            'discountedProductsCount'
        ));
    }
}