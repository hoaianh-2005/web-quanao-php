<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $user_id = Auth::id();

        $gh = Cart::with('sanpham')->where('user_id', $user_id)->get();
        $banner = [
            'big' => 'Giỏ hàng',
        ];
        return view('cart.index', compact('banner', 'gh'));
    }

    public function add($productId)
    {
        $user_id = Auth::id();
        $sp = Cart::with('sanpham')
            ->where('user_id', $user_id)
            ->where('product_id', $productId)
            ->first();

        if ($sp) {
            $sp->increment('quantity');
            $sp->total += $sp->price;
            $sp->save();
        } else {
            $p = Product::find($productId);
            Cart::create([
                'user_id' => $user_id,
                'product_id' => $productId,
                'quantity' => 1,
                'price' => $p->price,
                'total' => $p->price,
            ]);
        }
        return redirect()->back()->with('success', 'Đã thêm sản phẩm vào giỏ hàng');
    }

    public function update(Request $request, $cartId)
    {
        $cart = Cart::where('id', $cartId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $quantity = max(1, (int) $request->quantity);

        $cart->quantity = $quantity;

        $cart->total = $quantity * $cart->sanpham->price;

        $cart->save();

        return redirect()->back()->with('success', 'Đã cập nhật giỏ hàng!');
    }

    public function delete($id)
    {
        $sp = Cart::where('id',$id)->where('user_id', Auth::id());
        if ($sp) {
            $sp->delete();
        }
        return redirect()->back()->with('success', 'Đã xoá sản phẩm khỏi giỏ hàng');
    }
}
