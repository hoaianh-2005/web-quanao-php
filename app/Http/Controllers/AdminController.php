<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            return redirect()->intended('/admin/dashboard');
        }

        return back()->with('error', 'Email hoặc mật khẩu không đúng!');
    }

    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function products()
    {
        $products = Product::orderBy('id', 'desc')->get();
        return view('admin.products', compact('products'));
    }

    public function create()
    {
        return view('admin.product_add');
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

        $data['color'] = [$request->color];

        Product::create($data);
        return redirect('/admin/products')->with('success', 'Thêm sản phẩm thành công!');
    }
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.product_edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);


        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

        if ($request->has('color')) {
            $data['color'] = [$request->color];
        }

        $product->update($data);
        return redirect('/admin/products')->with('success', 'Cập nhật database thành công!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect('/admin/products')->with('success', 'Đã xóa sản phẩm vĩnh viễn!');
    }


    public function orders()
    {
        $orders = [
            (object) ['id' => 101, 'customer' => 'Nguyễn Văn Anh', 'total' => '550.000đ', 'status' => 'pending', 'date' => '2024-03-20'],
            (object) ['id' => 102, 'customer' => 'Trần Thị Bảo', 'total' => '1.200.000đ', 'status' => 'completed', 'date' => '2024-03-19'],
            (object) ['id' => 103, 'customer' => 'Lê Văn Cường', 'total' => '300.000đ', 'status' => 'cancelled', 'date' => '2024-03-18'],
            (object) ['id' => 104, 'customer' => 'Phạm Minh Tuấn', 'total' => '890.000đ', 'status' => 'pending', 'date' => '2024-03-18'],
            (object) ['id' => 105, 'customer' => 'Hoàng Thanh Trúc', 'total' => '2.150.000đ', 'status' => 'completed', 'date' => '2024-03-17'],
            (object) ['id' => 106, 'customer' => 'Đặng Đình Duy', 'total' => '450.000đ', 'status' => 'pending', 'date' => '2024-03-17'],
            (object) ['id' => 107, 'customer' => 'Ngô Mỹ Linh', 'total' => '150.000đ', 'status' => 'completed', 'date' => '2024-03-16'],
            (object) ['id' => 108, 'customer' => 'Bùi Xuân Huấn', 'total' => '3.500.000đ', 'status' => 'pending', 'date' => '2024-03-16'],
            (object) ['id' => 109, 'customer' => 'Lý Mạc Sầu', 'total' => '720.000đ', 'status' => 'cancelled', 'date' => '2024-03-15'],
            (object) ['id' => 110, 'customer' => 'Võ Hoàng Yến', 'total' => '980.000đ', 'status' => 'completed', 'date' => '2024-03-15'],
            (object) ['id' => 111, 'customer' => 'Trịnh Thăng Bình', 'total' => '660.000đ', 'status' => 'pending', 'date' => '2024-03-14'],
            (object) ['id' => 112, 'customer' => 'Sơn Tùng M-TP', 'total' => '5.000.000đ', 'status' => 'completed', 'date' => '2024-03-14'],
            (object) ['id' => 113, 'customer' => 'Đen Vâu', 'total' => '250.000đ', 'status' => 'pending', 'date' => '2024-03-13'],
            (object) ['id' => 114, 'customer' => 'Hồ Ngọc Hà', 'total' => '1.800.000đ', 'status' => 'completed', 'date' => '2024-03-13'],
            (object) ['id' => 115, 'customer' => 'Nguyễn Khoa Tóc Tiên', 'total' => '1.100.000đ', 'status' => 'pending', 'date' => '2024-03-12'],
            (object) ['id' => 116, 'customer' => 'Phan Mạnh Quỳnh', 'total' => '420.000đ', 'status' => 'cancelled', 'date' => '2024-03-12'],
            (object) ['id' => 117, 'customer' => 'Erik Lê', 'total' => '590.000đ', 'status' => 'completed', 'date' => '2024-03-11'],
            (object) ['id' => 118, 'customer' => 'Đức Phúc', 'total' => '830.000đ', 'status' => 'pending', 'date' => '2024-03-11'],
            (object) ['id' => 119, 'customer' => 'Hòa Minzy', 'total' => '2.400.000đ', 'status' => 'completed', 'date' => '2024-03-10'],
            (object) ['id' => 120, 'customer' => 'Chi Pu', 'total' => '3.100.000đ', 'status' => 'pending', 'date' => '2024-03-10'],
        ];

        return view('admin.orders', compact('orders'));
    }

    public function customers()
    {
        $customers = [
            (object) ['id' => 1, 'name' => 'Nguyễn Văn Anh', 'email' => 'anhnv@gmail.com', 'phone' => '0901234567', 'spent' => '5.500.000đ', 'rank' => 'Vàng', 'status' => 'active'],
            (object) ['id' => 2, 'name' => 'Trần Thị Bảo', 'email' => 'baott@gmail.com', 'phone' => '0912345678', 'spent' => '12.200.000đ', 'rank' => 'Kim cương', 'status' => 'active'],
            (object) ['id' => 3, 'name' => 'Lê Văn Cường', 'email' => 'cuonglv@gmail.com', 'phone' => '0987654321', 'spent' => '300.000đ', 'rank' => 'Đồng', 'status' => 'locked'],
            (object) ['id' => 4, 'name' => 'Phạm Minh Tuấn', 'email' => 'tuanpm@gmail.com', 'phone' => '0933445566', 'spent' => '2.890.000đ', 'rank' => 'Bạc', 'status' => 'active'],
            (object) ['id' => 5, 'name' => 'Hoàng Thanh Trúc', 'email' => 'truchtt@gmail.com', 'phone' => '0944556677', 'spent' => '8.150.000đ', 'rank' => 'Vàng', 'status' => 'active'],
            (object) ['id' => 6, 'name' => 'Đặng Đình Duy', 'email' => 'duydd@gmail.com', 'phone' => '0955667788', 'spent' => '0đ', 'rank' => 'Mới', 'status' => 'active'],
            (object) ['id' => 7, 'name' => 'Ngô Mỹ Linh', 'email' => 'linhnm@gmail.com', 'phone' => '0966778899', 'spent' => '15.150.000đ', 'rank' => 'Kim cương', 'status' => 'active'],
            (object) ['id' => 8, 'name' => 'Bùi Xuân Huấn', 'email' => 'huanrose@gmail.com', 'phone' => '0977889900', 'spent' => '45.000.000đ', 'rank' => 'V.I.P', 'status' => 'active'],
            (object) ['id' => 9, 'name' => 'Lý Mạc Sầu', 'email' => 'saulm@gmail.com', 'phone' => '0988990011', 'spent' => '720.000đ', 'rank' => 'Bạc', 'status' => 'locked'],
            (object) ['id' => 10, 'name' => 'Sơn Tùng M-TP', 'email' => 'tungmtp@gmail.com', 'phone' => '0999001122', 'spent' => '105.000.000đ', 'rank' => 'V.I.P', 'status' => 'active'],
        ];

        return view('admin.customers', compact('customers'));
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/admin');
    }
}