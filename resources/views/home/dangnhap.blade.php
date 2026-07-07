@extends('layouts.main')
@section('noidung')
    <div class="untree_co-section before-footer-section">
        <div class="container">
            <div class="row align-items-stretch">
                <div class="col-md-6">
                    <div class="text-center h-100 d-flex flex-column justify-content-center">
                        <img src="images/login-image.jpg" alt="Hình ảnh đăng nhập" class="img-fluid">
                        <p class="mt-3 text-muted">Mới tham gia website của chúng tôi? Có rất nhiều tiến bộ trong khoa học và công nghệ mỗi ngày, và đây là một ví dụ tốt: <a href="{{ url('/dang-ky') }}" class="text-primary">Tạo tài khoản</a></p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="login-form p-3 bg-light border rounded h-100 d-flex flex-column justify-content-center">
                        <h2 class="text-center h4 mb-4 text-dark">ĐĂNG NHẬP ĐỂ VÀO</h2>
                        @if ($errors->any())
                            <div style="color:red">
                                {{ $errors->first() }}
                            </div>
                        @endif
                        <form action="{{url('dang-nhap')}}" method="post">
                            <div class="form-group mb-3">
                                <input type="text" class="form-control" placeholder="Tên người dùng" id="name" name="email" required>
                            </div>
                            <div class="form-group mb-3">
                                <input type="password" class="form-control" placeholder="Mật khẩu" id="password" name="password" required>
                            </div>
                            <div class="form-group mb-3">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="remember" name="remember">
                                    <label class="custom-control-label text-muted" for="remember">Giữ đăng nhập</label>
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <button type="submit" class="btn btn-success btn-block">ĐĂNG NHẬP</button>
                            </div>
                            <div class="text-center">
                                <a href="#" class="text-muted">Quên mật khẩu?</a>
                            </div>
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection