@extends('layouts.main')

@section('noidung')
    <div class="untree_co-section before-footer-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="login-form p-4 bg-light border rounded">
                        <h2 class="text-center h4 mb-4 text-dark">TẠO TÀI KHOẢN MỚI</h2>
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form action="{{ url('/dang-ky') }}" method="post">
                            @csrf
                            <div class="form-group mb-3">
                                <label for="name">Họ và tên</label>
                                <input type="text" class="form-control" placeholder="Nhập họ và tên của bạn" id="name"
                                    name="name" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="email">Địa chỉ Email</label>
                                <input type="email" class="form-control" placeholder="Nhập email của bạn" id="email"
                                    name="email" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="password">Mật khẩu</label>
                                <input type="password" class="form-control" placeholder="Nhập mật khẩu" id="password"
                                    name="password" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="password_confirmation">Xác nhận Mật khẩu</label>
                                <input type="password" class="form-control" placeholder="Nhập lại mật khẩu"
                                    id="password_confirmation" name="password_confirmation" required>
                            </div>
                            <div class="form-group mb-4">
                                <button type="submit" class="btn btn-primary btn-block">ĐĂNG KÝ</button>
                            </div>
                            <div class="text-center">
                                <a href="{{ url('/dang-nhap') }}" class="text-muted">Bạn đã có tài khoản? Đăng nhập</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection