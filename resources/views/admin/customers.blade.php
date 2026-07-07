<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý khách hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(180deg, #4e73df 0%, #224abe 100%);
            --sidebar-width: 280px;
        }

        body {
            background-color: #f8f9fc;
            font-family: 'Inter', sans-serif;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            background: var(--primary-gradient);
            color: white;
        }

        .sidebar a {
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            padding: 0.8rem 1.2rem;
            display: flex;
            align-items: center;
            border-radius: 12px;
            margin: 0.3rem 1.2rem;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
        }

        /* Rank Colors */
        .rank-vip {
            background: #6f42c1;
            color: white;
        }

        .rank-kim-cuong {
            background: #36b9cc;
            color: white;
        }

        .rank-vang {
            background: #f6c23e;
            color: black;
        }

        .rank-bac {
            background: #aab2bd;
            color: white;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="p-4 text-center fw-bold text-uppercase">Clothing Admin</div>
        <hr class="mx-3">
        <a href="{{ url('/admin/dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
        <a href="{{ url('/admin/orders') }}"><i class="fas fa-shopping-cart me-2"></i> Đơn hàng</a>
        <a href="#" class="bg-white text-primary"><i class="fas fa-users me-2"></i> Khách hàng</a>
        <a href="#"><i class="fas fa-box me-2"></i> Sản phẩm</a>
                <div class="nav-item">
            <a href="{{ url('/admin/products') }}" class="{{ Request::is('admin/products*') ? 'active' : '' }}">
                <i class="fas fa-edit me-2"></i>Chỉnh sửa sản phẩm
            </a>
        </div>
    </div>

    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-gray-800">Quản lý khách hàng</h3>
            <div class="d-flex gap-2">
                <input type="text" class="form-control form-control-sm" placeholder="Tìm khách hàng...">
                <button class="btn btn-primary btn-sm px-3">Lọc</button>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover m-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Khách hàng</th>
                            <th>Liên hệ</th>
                            <th>Hạng</th>
                            <th>Tổng chi tiêu</th>
                            <th>Trạng thái</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $user)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <img src="https://ui-avatars.com/api/?name={{$user->name}}&background=random"
                                            class="rounded-circle me-3" width="35">
                                        <div class="fw-bold">{{ $user->name }}</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small">{{ $user->email }}</div>
                                    <div class="text-muted small">{{ $user->phone }}</div>
                                </td>
                                <td>
                                    <span class="badge rank-{{ Str::slug($user->rank) }}">
                                        {{ $user->rank }}
                                    </span>
                                </td>
                                <td class="fw-bold text-success">{{ $user->spent }}</td>
                                <td>
                                    @if($user->status == 'active')
                                        <span class="text-success small"><i class="fas fa-circle me-1"
                                                style="font-size: 8px;"></i> Đang hoạt động</span>
                                    @else
                                        <span class="text-danger small"><i class="fas fa-circle me-1"
                                                style="font-size: 8px;"></i> Bị khóa</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-light text-primary"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-sm btn-light text-danger"><i class="fas fa-ban"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>