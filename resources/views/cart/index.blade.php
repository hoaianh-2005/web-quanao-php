@extends('layouts.main')

@section('noidung')

    <div class="untree_co-section before-footer-section">
        <div class="container">
            <div class="row mb-5">
                <form class="col-md-12" method="post">
                    <div class="site-blocks-table">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="product-thumbnail">Hình ảnh</th>
                                    <th class="product-name">Sản phẩm</th>
                                    <th class="product-price">Giá</th>
                                    <th class="product-quantity">Số lượng</th>
                                    <th class="product-total">Tổng cộng</th>
                                    <th class="product-remove">Xóa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($gh as $i)
                                    <tr>
                                        <td class="product-thumbnail">
                                            <img style="width: 150px" src="{{ $i->sanpham->img }}" alt="Image"
                                                class="img-fluid">
                                        </td>
                                        <td class="product-name">
                                            <h2 class="h5 text-black">{{ $i->sanpham->name }}</h2>
                                        </td>
                                        <td>{{ number_format($i->sanpham->price) }}</td>
                                        <td>
                                            <div class="input-group mb-3 d-flex align-items-center quantity-container"
                                                style="max-width: 120px;">
                                                <form method="post" action="{{ url('/gio-hang/update/' . $i->id) }}"
                                                    class="quantity-form d-inline">
                                                    @csrf
                                                    <div class="input-group" style="width: 130px;">
                                                        <button type="button"
                                                            class="btn btn-outline-secondary decrease">-</button>
                                                        <input type="number" name="quantity"
                                                            class="form-control text-center quantity-input"
                                                            value="{{ $i->quantity }}" min="1" style="width: 50px;">
                                                        <button type="button"
                                                            class="btn btn-outline-secondary increase">+</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </td>
                                        <td>{{ number_format($i->total) }}</td>
                                        <td>
                                            <a href="{{ url('/gio-hang/delete/' . $i->id) }}"
                                                onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')"
                                                class="btn btn-black btn-sm">X</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>



            <div class="row">
                <div class="col-md-6">
                    <div class="row mb-5">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <a href="{{ url('/lich-su-mua-hang') }}" class="btn btn-black btn-sm btn-block">Lịch sử mua hàng</a>
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-outline-black btn-sm btn-block">Tiếp tục mua sắm</button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="text-black h4" for="coupon">Mã giảm giá</label>
                            <p>Nhập mã giảm giá của bạn nếu có.</p>
                        </div>
                        <div class="col-md-8 mb-3 mb-md-0">
                            <input type="text" class="form-control py-3" id="coupon" placeholder="Mã giảm giá">
                        </div>
                        <div class="col-md-4">
                            <button class="btn btn-black">Áp dụng</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 pl-5">
                    <div class="row justify-content-end">
                        <div class="col-md-7">
                            <div class="row">
                                <div class="col-md-12 text-right border-bottom mb-5">
                                    <h3 class="text-black h4 text-uppercase">Tổng tiền giỏ hàng</h3>
                                </div>
                            </div>
                            @php
                                $subtotal = $gh->sum('total');
                                $total = $subtotal;
                            @endphp
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <span class="text-black">Tạm tính</span>
                                </div>
                                <div class="col-md-6 text-right">
                                    <strong class="text-black">{{ number_format($subtotal) }}</strong>
                                </div>
                            </div>
                            <div class="row mb-5">
                                <div class="col-md-6">
                                    <span class="text-black">Tổng cộng</span>
                                </div>
                                <div class="col-md-6 text-right">
                                    <strong class="text-black">{{ number_format($total) }}</strong>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <button type="button" id="proceedToCheckoutBtn" class="btn btn-black btn-lg py-3 btn-block">Tiến hành thanh toán</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Checkout Form Modal -->
    <div id="checkoutFormModal"
        style="display: none; position: fixed; z-index: 1001; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4);">
        <div
            style="background-color: #fefefe; margin: 10% auto; padding: 20px; border: 1px solid #888; width: 90%; max-width: 500px; text-align: center; border-radius: 10px;">
            <span onclick="closeCheckoutForm()"
                style="color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
            <h2>Thông tin thanh toán</h2>
            <form id="checkoutDetailsForm" style="text-align: left; margin-top: 20px;">
                <div class="form-group mb-3">
                    <label for="fullName">Họ và tên:</label>
                    <input type="text" class="form-control" id="fullName" placeholder="Nhập họ và tên" required>
                </div>
                <div class="form-group mb-3">
                    <label for="phoneNumber">Số điện thoại:</label>
                    <input type="tel" class="form-control" id="phoneNumber" placeholder="Nhập số điện thoại" required>
                </div>
                <div class="form-group mb-4">
                    <label for="address">Địa chỉ:</label>
                    <textarea class="form-control" id="address" rows="3" placeholder="Nhập địa chỉ nhận hàng" required></textarea>
                </div>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-primary btn-block mb-2" id="payWithQrBtn">Thanh toán bằng QR Code</button>
                    <button type="button" class="btn btn-success btn-block" id="payWithCashBtn">Thanh toán bằng tiền mặt</button>
                </div>
            </form>
        </div>
    </div>
    <!-- QR Code Modal -->
    <div id="qrCodeModal"
        style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4);">
        <div
            style="background-color: #fefefe; margin: 15% auto; padding: 20px; border: 1px solid #888; width: 80%; max-width: 300px; text-align: center; border-radius: 10px;">
            <span onclick="closeQrCode()"
                style="color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
            <h2>Quét mã QR để thanh toán</h2>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=https://github.com/tattucuong"
                alt="QR Code">
            <p style="margin-top: 15px;">Nội dung chuyển khoản: Thanh toán đơn hàng</p>
        </div>
    </div>


@endsection



<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.quantity-form').forEach(form => {
            const input = form.querySelector('.quantity-input');
            const decrease = form.querySelector('.decrease');
            const increase = form.querySelector('.increase');

            function submit() {
                if (parseInt(input.value) < 1) input.value = 1;
                form.submit();
            }

            increase.addEventListener('click', () => {
                input.value = parseInt(input.value) + 1;
                submit();
            });

            decrease.addEventListener('click', () => {
                if (parseInt(input.value) > 1) {
                    input.value = parseInt(input.value) - 1;
                    submit();
                }
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    submit();
                }
            });

            input.addEventListener('blur', () => {
                if (input.value.trim() === '' || parseInt(input.value) < 1) {
                    input.value = 1;
                }
                submit();
            });
        });

        const proceedToCheckoutBtn = document.getElementById('proceedToCheckoutBtn');
        const checkoutFormModal = document.getElementById('checkoutFormModal');
        const payWithQrBtn = document.getElementById('payWithQrBtn');
        const payWithCashBtn = document.getElementById('payWithCashBtn');
        const qrCodeModal = document.getElementById('qrCodeModal');

        if (proceedToCheckoutBtn) {
            proceedToCheckoutBtn.addEventListener('click', function() {
                showCheckoutForm();
            });
        }

        if (payWithQrBtn) {
            payWithQrBtn.addEventListener('click', function() {
                showQrPaymentModal();
                closeCheckoutForm();
            });
        }

        if (payWithCashBtn) {
            payWithCashBtn.addEventListener('click', function() {
                closeCheckoutForm();
                alert('Bạn đã chọn thanh toán bằng tiền mặt. Đơn hàng của bạn sẽ được xử lý. Cảm ơn!');
            });
        }

        function showCheckoutForm() {
            checkoutFormModal.style.display = 'block';
        }

        function closeCheckoutForm() {
            checkoutFormModal.style.display = 'none';
            document.getElementById('checkoutDetailsForm').reset();
        }

        function showQrPaymentModal() {
            qrCodeModal.style.display = 'block';
        }

        function closeQrPaymentModal() {
            qrCodeModal.style.display = 'none';
        }

        window.closeCheckoutForm = closeCheckoutForm;
        window.closeQrCode = closeQrPaymentModal;
    });
</script>