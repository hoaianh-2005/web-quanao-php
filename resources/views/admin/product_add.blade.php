<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sản phẩm mới</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container" style="max-width: 800px;">
        <div class="card shadow">
            <div class="card-header bg-primary text-white"><h5>Thêm sản phẩm mới</h5></div>
            <div class="card-body">
                <form action="{{ route('admin.products.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Tên sản phẩm</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Giá (price)</label>
                            <input type="number" name="price" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Màu sắc</label>
                            <input type="text" name="color" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Link ảnh (URL từ 4menshop)</label>
                        <input type="text" name="img" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Mô tả chi tiết</label>
                        <textarea name="detail" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Danh mục (catid)</label>
                        <input type="number" name="catid" class="form-control" value="6">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Lưu sản phẩm vào Database</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>