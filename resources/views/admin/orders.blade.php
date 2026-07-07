<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý đơn hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Sử dụng lại CSS Sidebar từ Dashboard bạn đã có */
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

        .badge-pending {
            background-color: #f6c23e;
            color: white;
        }

        .badge-completed {
            background-color: #1cc88a;
            color: white;
        }

        .badge-cancelled {
            background-color: #e74a3b;
            color: white;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="p-4 text-center fw-bold text-uppercase">Clothing Admin</div>
        <hr class="mx-3">
        <a href="{{ url('/admin/dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
        <a href="#" class="bg-white text-primary"><i class="fas fa-shopping-cart me-2"></i> Đơn hàng</a>
        <a href="orders"><i class="fas fa-box me-2"></i> Sản phẩm</a>
                <div class="nav-item">
            <a href="customers">
                <i class="fas fa-users"></i>
                <span>Khách hàng</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ url('/admin/products') }}" class="{{ Request::is('admin/products*') ? 'active' : '' }}">
                <i class="fas fa-edit me-2"></i>Chỉnh sửa sản phẩm
            </a>
        </div>
        <div style="position: absolute; bottom: 20px; width: 100%; padding: 0 1.2rem;">
            <a href="{{ route('logout') }}" class="bg-danger text-white justify-content-center"><i
                    class="fas fa-sign-out-alt me-2"></i> Đăng xuất</a>
        </div>
    </div>

    <div class="content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-gray-800">Danh sách đơn hàng</h3>
            <button class="btn btn-primary btn-sm shadow-sm"><i class="fas fa-plus me-1"></i> Tạo đơn mới</button>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover m-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td class="ps-4 fw-bold">#{{ $order->id }}</td>
                                <td>{{ $order->customer }}</td>
                                <td>{{ $order->date }}</td>
                                <td><span class="text-primary fw-bold">{{ $order->total }}</span></td>
                                <td>
                                    <span class="badge rounded-pill badge-{{ $order->status }}">
                                        {{ $order->status == 'pending' ? 'Chờ xử lý' : ($order->status == 'completed' ? 'Đã giao' : 'Đã hủy') }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-info me-1"><i class="fas fa-eye"></i></button>
                                    <button class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></button>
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