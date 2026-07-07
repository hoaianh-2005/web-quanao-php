@extends('layouts.main')
@section('noidung')
    <div class="untree_co-section before-footer-section">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-lg-6">
                    <img src="{{ $sp->img }}" class="img-fluid" alt="{{ $sp->name }}">
                </div>

                <div class="col-lg-6">
                    <h2 class="mb-3">{{ $sp->name }}</h2>
                    <p class="text-muted mb-2">
                        <strong>Giá:</strong> <span class="text-danger">${{ $sp->price }}</span>
                    </p>
                    <p><strong>Danh mục:</strong> {{ $sp->category ?? 'Chưa phân loại' }}</p>
                    <p><strong>Tình trạng:</strong> {{ $sp->status ?? 'Còn hàng' }}</p>
                    <p class="mt-3">{{ $sp->description ?? 'Mô tả sản phẩm đang được cập nhật.' }}</p>

                    <form action="{{ url('/gio-hang/add/' . $sp->id) }}" method="POST" class="mt-4">
                        @csrf
                        <div class="d-flex align-items-center mb-3">
                            <label for="quantity" class="me-2">Số lượng:</label>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" class="form-control w-25">
                        </div>
                        <button type="submit" class="btn btn-warning text-white">Thêm vào giỏ hàng</button>
                    </form>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-12">
                    <ul class="nav nav-tabs" id="productTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#desc">Mô tả</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#spec">Thông số</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#review">Đánh giá</a>
                        </li>
                    </ul>

                    <div class="tab-content mt-3">
                        <div class="tab-pane fade show active" id="desc">
                            <p>{{ $sp->description ?? 'Chưa có mô tả chi tiết.' }}</p>
                        </div>
                        <div class="tab-pane fade" id="spec">
                            <p>Thông tin kỹ thuật đang được cập nhật...</p>
                        </div>
                        <div class="tab-pane fade" id="review">
                            <p>Chưa có đánh giá nào cho sản phẩm này.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection