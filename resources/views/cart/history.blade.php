@extends('layouts.main')

@section('noidung')
<div class="untree_co-section before-footer-section">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="display-4 text-black mb-5">Lịch sử mua hàng</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="p-3 p-lg-5 border bg-white">
                    <table class="table site-block-table no-border" id="purchaseHistoryTable">
                        <thead>
                            <tr>
                                <th>Mã đơn hàng</th>
                                <th>Ngày mua</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                                <th>Chi tiết</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#DH001</td>
                                <td>2023-01-15</td>
                                <td>1.500.000 VNĐ</td>
                                <td>Đã giao</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH002</td>
                                <td>2023-02-20</td>
                                <td>850.000 VNĐ</td>
                                <td>Đã giao</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH003</td>
                                <td>2023-03-01</td>
                                <td>2.100.000 VNĐ</td>
                                <td>Đang xử lý</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH004</td>
                                <td>2023-03-10</td>
                                <td>400.000 VNĐ</td>
                                <td>Đã hủy</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH005</td>
                                <td>2023-04-05</td>
                                <td>1.200.000 VNĐ</td>
                                <td>Đã giao</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH006</td>
                                <td>2023-04-18</td>
                                <td>750.000 VNĐ</td>
                                <td>Đã giao</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH007</td>
                                <td>2023-05-01</td>
                                <td>3.000.000 VNĐ</td>
                                <td>Đang xử lý</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH008</td>
                                <td>2023-05-15</td>
                                <td>950.000 VNĐ</td>
                                <td>Đã giao</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH009</td>
                                <td>2023-06-02</td>
                                <td>1.800.000 VNĐ</td>
                                <td>Đã giao</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH010</td>
                                <td>2023-06-20</td>
                                <td>600.000 VNĐ</td>
                                <td>Đã hủy</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH011</td>
                                <td>2023-07-07</td>
                                <td>2.500.000 VNĐ</td>
                                <td>Đang xử lý</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH012</td>
                                <td>2023-07-25</td>
                                <td>1.100.000 VNĐ</td>
                                <td>Đã giao</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH013</td>
                                <td>2023-08-10</td>
                                <td>450.000 VNĐ</td>
                                <td>Đã giao</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH014</td>
                                <td>2023-08-28</td>
                                <td>1.300.000 VNĐ</td>
                                <td>Đã giao</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH015</td>
                                <td>2023-09-05</td>
                                <td>700.000 VNĐ</td>
                                <td>Đang xử lý</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH016</td>
                                <td>2023-09-19</td>
                                <td>2.000.000 VNĐ</td>
                                <td>Đã giao</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH017</td>
                                <td>2023-10-01</td>
                                <td>800.000 VNĐ</td>
                                <td>Đã giao</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH018</td>
                                <td>2023-10-14</td>
                                <td>1.600.000 VNĐ</td>
                                <td>Đã giao</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH019</td>
                                <td>2023-11-03</td>
                                <td>550.000 VNĐ</td>
                                <td>Đã hủy</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH020</td>
                                <td>2023-11-20</td>
                                <td>2.200.000 VNĐ</td>
                                <td>Đang xử lý</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH021</td>
                                <td>2023-12-08</td>
                                <td>1.000.000 VNĐ</td>
                                <td>Đã giao</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH022</td>
                                <td>2023-12-25</td>
                                <td>3.500.000 VNĐ</td>
                                <td>Đã giao</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH023</td>
                                <td>2024-01-01</td>
                                <td>1.900.000 VNĐ</td>
                                <td>Đã giao</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                            <tr>
                                <td>#DH024</td>
                                <td>2024-01-15</td>
                                <td>700.000 VNĐ</td>
                                <td>Đã giao</td>
                                <td><a href="#">Xem</a></td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="text-center mt-5">
                        <a href="{{ url('/gio-hang') }}" class="btn btn-primary btn-md">Quay lại Giỏ hàng</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
