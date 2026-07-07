<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard Pro - Clothing Shop</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --primary-gradient: linear-gradient(180deg, #4e73df 0%, #224abe 100%);
            --sidebar-width: 280px;
        }

        body {
            background-color: #f8f9fc;
            font-family: 'Inter', sans-serif;
            margin: 0;
        }

        /* --- SIDEBAR STYLE --- */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            background: var(--primary-gradient);
            color: white;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 2rem 1.5rem;
            font-size: 1.25rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar hr {
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            margin: 0 1.5rem 1.5rem 1.5rem;
        }

        .nav-item {
            padding: 0.3rem 1.2rem;
        }

        .sidebar a {
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            padding: 0.8rem 1.2rem;
            display: flex;
            align-items: center;
            border-radius: 12px;
            transition: all 0.3s;
            font-weight: 500;
        }

        .sidebar a i {
            width: 25px;
            font-size: 1.1rem;
            margin-right: 10px;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(5px);
        }

        .sidebar a.active {
            background: white;
            color: #4e73df;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* --- CONTENT STYLE --- */
        .content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            transition: all 0.3s;
        }

        .topbar {
            background: white;
            padding: 0.75rem 1.5rem;
            border-radius: 15px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.05);
            margin-bottom: 2rem;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .border-left-primary {
            border-left: 0.25rem solid #4e73df !important;
        }

        .border-left-success {
            border-left: 0.25rem solid #1cc88a !important;
        }

        .border-left-info {
            border-left: 0.25rem solid #36b9cc !important;
        }

        .border-left-warning {
            border-left: 0.25rem solid #f6c23e !important;
        }

        .text-xs {
            font-size: .7rem;
            text-transform: uppercase;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-tshirt me-2"></i>
            <span>Clothing Admin</span>
        </div>

        <hr>

        <div class="nav-item">
            <a href="#" class="active">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="products">
                <i class="fas fa-box"></i>
                <span>Sản phẩm</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="orders">
                <i class="fas fa-shopping-cart"></i>
                <span>Đơn hàng</span>
            </a>
        </div>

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
            <a href="{{ route('logout') }}" class="text-white bg-danger justify-content-center">
                <i class="fas fa-sign-out-alt"></i>
                <span>Đăng xuất</span>
            </a>
        </div>
    </div>

    <div class="content">

        <div class="topbar d-flex justify-content-between align-items-center">
            <h5 class="m-0 fw-bold text-gray-800">Tổng quan hệ thống</h5>
            <div class="user-info d-flex align-items-center">
                <span class="me-3 small text-muted">Chào mừng, <strong>Quản trị viên</strong></span>
                <img src="https://ui-avatars.com/api/?name=Admin&background=4e73df&color=fff" class="rounded-circle"
                    width="35">
            </div>
        </div>

        <div class="row">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card h-100 py-2 border-left-primary">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary mb-1">Doanh thu (Tháng)</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">40.000.000đ</div>
                            </div>
                            <div class="col-auto text-success small fw-bold">
                                <i class="fas fa-arrow-up"></i> 12%
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card h-100 py-2 border-left-success">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success mb-1">Đơn hàng mới</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">215</div>
                            </div>
                            <div class="col-auto text-success small fw-bold">
                                <i class="fas fa-arrow-up"></i> 5%
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card h-100 py-2 border-left-info">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info mb-1">Khách hàng mới</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">48</div>
                            </div>
                            <div class="col-auto text-danger small fw-bold">
                                <i class="fas fa-arrow-down"></i> 2%
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card h-100 py-2 border-left-warning">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning mb-1">Tỉ lệ chốt đơn</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">65%</div>
                            </div>
                            <div class="col-auto text-success small fw-bold">
                                <i class="fas fa-arrow-up"></i> 8%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card shadow p-4">
                    <h6 class="fw-bold text-primary mb-4">Phân tích doanh thu theo tuần</h6>
                    <canvas id="revenueChart" height="300"></canvas>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card shadow p-4">
                    <h6 class="fw-bold text-primary mb-4">Cơ cấu mặt hàng bán chạy</h6>
                    <canvas id="productPieChart"></canvas>
                </div>
            </div>
        </div>

    </div>

    <script>
        const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctxRevenue, {
            type: 'line',
            data: {
                labels: ['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'CN'],
                datasets: [{
                    label: 'Doanh thu (trđ)',
                    data: [5, 12, 8, 20, 15, 28, 35],
                    borderColor: '#4e73df',
                    backgroundColor: 'rgba(78, 115, 223, 0.05)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });

        const ctxPie = document.getElementById('productPieChart').getContext('2d');
        new Chart(ctxPie, {
            type: 'doughnut',
            data: {
                labels: ['Áo thun', 'Quần Jean', 'Áo khoác', 'Giày'],
                datasets: [{
                    data: [40, 25, 20, 15],
                    backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e'],
                    hoverOffset: 10
                }]
            },
            options: {
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, padding: 20 } }
                }
            }
        });
    </script>

</body>

</html>