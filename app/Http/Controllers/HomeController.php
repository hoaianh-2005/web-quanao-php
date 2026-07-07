<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Product;
use App\Models\User; // Đã thêm
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // Đã thêm

class HomeController extends Controller
{
    //Trang chủ
    public function trangchu()
    {
        $home = [
            'big' => 'Thời trang mới Phong cách mới',
        ];
        return view('home.welcome', ['active' => 'home', 'banner' => $home]);
    }

    public function dangNhap(Request $request)
    {
        if ($request->isMethod('POST')) {

            $kt = $request->validate([
                'email' => ['required'],
                'password' => ['required', 'min:6'],
            ], [
                'email.required' => 'Vui lòng nhập tên tài khoản',
                'password.required' => 'Vui lòng nhập mật khẩu',
                'password.min' => 'Mật khẩu ít nhất 6 ký tự'
            ]);
            if (Auth::attempt($kt)) {
                $request->session()->regenerate();
                return redirect('/');
            }
            return back()->withErrors([
                'name' => 'Sai thông tin đăng nhập'
            ]);
        }

        $login = [
            'big' => 'Đăng nhập',
        ];
        return view('home.dangnhap', ['banner' => $login]);
    }

    public function dangKy(Request $request)
    {
        if ($request->isMethod('POST')) {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'min:6', 'confirmed'], // Thêm 'confirmed' tại đây
            ], [
                'name.required' => 'Vui lòng nhập họ tên',
                'email.required' => 'Vui lòng nhập email',
                'email.email' => 'Email không đúng định dạng',
                'email.unique' => 'Email này đã tồn tại',
                'password.required' => 'Vui lòng nhập mật khẩu',
                'password.min' => 'Mật khẩu phải từ 6 ký tự',
                'password.confirmed' => 'Mật khẩu xác nhận không khớp', // Thêm thông báo này
            ]);

            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            return redirect('/dang-nhap')->with('success', 'Đăng ký thành công!');
        }

        $register = [
            'big' => 'Đăng ký tài khoản',
        ];
        return view('home.dangky', ['banner' => $register]);
    }

    public function dangXuat(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/dang-nhap');
    }

    public function search(Request $request)
    {
        $banner = [
            'big' => 'Tìm kiếm'
        ];

        $s = $request->query('s');

        $product = Product::with('menus')->where('name', 'like', "%$s%")->get();

        return view('home.search', compact('banner', 'product'));
    }
}