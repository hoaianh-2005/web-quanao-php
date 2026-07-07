<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/admin', [AdminController::class, 'index']);
Route::post('/admin/login', [AdminController::class, 'login']);

// Trang Dashboard
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// Quản lý đơn hàng
Route::get('/admin/orders', [AdminController::class, 'orders'])->name('admin.orders');

// Quản lý khách hàng
Route::get('/admin/customers', [AdminController::class, 'customers'])->name('admin.customers');

// Trang sản phẩm (Danh sách)
Route::get('/admin/products', [AdminController::class, 'products'])->name('admin.products');

Route::get('/admin/products/create', [AdminController::class, 'create'])->name('admin.products.create');
Route::post('/admin/products/store', [AdminController::class, 'store'])->name('admin.products.store');
Route::get('/admin/products/edit/{id}', [AdminController::class, 'edit'])->name('admin.products.edit');
Route::post('/admin/products/update/{id}', [AdminController::class, 'update'])->name('admin.products.update');
Route::get('/admin/products/delete/{id}', [AdminController::class, 'destroy'])->name('admin.products.delete');

// Trang chủ
Route::get('/', [HomeController::class, 'trangchu']);

Route::get('/dang-nhap', [HomeController::class, 'dangNhap'])->name('login');
Route::post('/dang-nhap', [HomeController::class, 'dangNhap']);

// đăng ký
Route::get('/dang-ky', [HomeController::class, 'dangKy'])->name('register');
Route::post('/dang-ky', [HomeController::class, 'dangKy']);

Route::get('/lich-su-mua-hang', function () {
    return view('cart.history');
});
Route::get('/dang-xuat', [HomeController::class, 'dangXuat'])->name('logout');
Route::get('/tim-kiem', [HomeController::class, 'search']);

Route::middleware('auth')->group(function () {
    Route::get('/gio-hang', [CartController::class, 'index']);

    Route::post('/gio-hang/add/{productId}', [CartController::class, 'add']);

    Route::post('/gio-hang/update/{cartId}', [CartController::class, 'update']);

    Route::get('/gio-hang/delete/{id}', [CartController::class, 'delete']);
});

Route::get('/{cat}/{slug}-{id}.html', [ProductController::class, 'chiTietSanPham'])->where([
    'slug' => '.*',
    'id' => '[0-9]+'
]);

Route::get('/{cat}/{p?}', [ProductController::class, 'index'])
    ->where('p', '[a-z0-9\-]+');