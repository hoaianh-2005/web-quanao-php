<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm | Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4e73df;
            --sidebar-width: 280px;
        }

        body {
            background-color: #f8f9fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            background: linear-gradient(180deg, #4e73df 0%, #224abe 100%);
            color: white;
        }

        .sidebar a {
            color: rgba(255, 255, 255, .8);
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255, 255, 255, .1);
            color: white;
            border-left: 4px solid #fff;
        }

        .content {
            margin-left: var(--sidebar-width);
            padding: 30px;
        }

        .product-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .img-preview {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="p-4 text-center">
            <h4 class="fw-bold">ADMIN SHOP</h4>
        </div>
        <hr>
        <a href="{{ url('/admin/dashboard') }}"><i class="fas fa-home me-2"></i> Dashboard</a>
        <a href="{{ url('/admin/products') }}" class="{{ Request::is('admin/products') ? 'active' : '' }}"><i
                class="fas fa-box me-2"></i> Sản phẩm</a>
        <a href="{{ url('/admin/orders') }}"><i class="fas fa-shopping-cart me-2"></i> Đơn hàng</a>
        <a href="{{ url('/admin/customers') }}"><i class="fas fa-users me-2"></i> Khách hàng</a>
        <div class="nav-item">
            <a href="{{ url('/admin/products') }}" class="{{ Request::is('admin/products*') ? 'active' : '' }}">
                <i class="fas fa-edit me-2"></i>Chỉnh sửa sản phẩm
            </a>
        </div>
    </div>

    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 mb-0 text-gray-800 font-weight-bold">Danh sách Sản phẩm</h2>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> Thêm mới
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card product-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>Hình ảnh</th>
                                <th>Tên sản phẩm</th>
                                <th>Giá niêm yết</th>
                                <th>Màu sắc</th>
                                <th>Chi tiết</th>
                                <th class="text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $pro)
                                <tr>
                                    <td class="ps-4 fw-bold">#{{ $pro->id }}</td>
                                    <td>
                                        <img src="{{ $pro->img }}" class="img-preview" alt="product"
                                            onerror="this.src='https://via.placeholder.com/60'">
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $pro->name }}</div>
                                        <span class="badge bg-info text-dark"
                                            style="font-size: 10px;">{{ $pro->slug }}</span>
                                    </td>
                                    <td><strong class="text-danger">{{ number_format($pro->price, 0, ',', '.') }}đ</strong>
                                    </td>
                                    <td>{{ is_array($pro->color) ? implode(', ', $pro->color) : $pro->color }}</td>
                                    <td><small class="text-muted text-truncate d-inline-block"
                                            style="max-width: 150px;">{{ $pro->detail }}</small></td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.products.edit', $pro->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <a href="{{ route('admin.products.delete', $pro->id) }}"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này khỏi database?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>