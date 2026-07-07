<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container" style="max-width: 800px;">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark"><h5>Chỉnh sửa sản phẩm #{{ $product->id }}</h5></div>
            <div class="card-body">
                <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Tên sản phẩm</label>
                        <input type="text" name="name" class="form-control" value="{{ $product->name }}">
                    </div>
                    <div class="mb-3">
                        <label>Giá bán</label>
                        <input type="number" name="price" class="form-control" value="{{ $product->price }}">
                    </div>
                    <div class="mb-3">
                        <label>Hình ảnh (URL)</label>
                        <input type="text" name="img" class="form-control" value="{{ $product->img }}">
                    </div>
                    <div class="mb-3">
                        <label>Mô tả</label>
                        <textarea name="detail" class="form-control" rows="3">{{ $product->detail }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-warning w-100">Cập nhật ngay</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>