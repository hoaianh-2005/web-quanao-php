<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index($cat, $p = null)
    {
        $category = Menu::where('slug', $cat)->first();

        if (!$category) {
            abort(404);
        }

        $banner = [
            'big'   => $category->name,
            'small' => $category->name
        ];

        $sp = Product::where('catid', $category->catid)
            ->whereNull('parent_id')
            ->get();

        return view('product.index', ['cat' => $cat], compact('banner', 'sp'));
    }

    public function chiTietSanPham($cat, $slug, $id)
    {
        $category = Menu::where('slug', $cat)->first();

        if (!$category) {
            abort(404);
        }

        $banner = [
            'big' => $category->name,
        ];

        $sp = Product::findOrFail($id);

        return view('product.chitiet', ['cat' => $cat], compact('banner', 'sp'));
    }
}