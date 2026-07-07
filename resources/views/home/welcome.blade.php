@extends('layouts.main')
@section('noidung')
    <!-- Start Product Section -->
    <div class="product-section">
        <div class="container">
            <div class="row">

                <!-- Start Column 1 -->
                <div class="col-md-12 col-lg-3 mb-5 mb-lg-0">
                    <h2 class="mb-4 section-title">Sản phẩm được chế tác từ chất liệu cao cấp.</h2>
                    <p class="mb-4">Khám phá bộ sưu tập thời trang mới nhất của chúng tôi, được thiết kế tinh tế và chất
                        lượng vượt trội.</p>
                    <p><a href="shop.html" class="btn">Khám phá ngay</a></p>
                </div>
                <!-- End Column 1 -->

                <!-- Start Column 2 -->
                <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0">
                    <a class="product-item" href="cart.html">
                        <img src="images/product01.png" class="img-fluid product-thumbnail">
                        <h3 class="product-title">ÁO THUN TAY LỠ HI I CAN`T CHGE</h3>
                        <strong class="product-price">130.000đ</strong>

                        <span class="icon-cross">
                            <img src="images/cross.svg" class="img-fluid">
                        </span>
                    </a>
                </div>
                <!-- End Column 2 -->

                <!-- Start Column 3 -->
                <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0">
                    <a class="product-item" href="cart.html">
                        <img src="images/product02.png" class="img-fluid product-thumbnail">
                        <h3 class="product-title">IN PET MIKEBEAR</h3>
                        <strong class="product-price">140.000đ</strong>

                        <span class="icon-cross">
                            <img src="images/cross.svg" class="img-fluid">
                        </span>
                    </a>
                </div>
                <!-- End Column 3 -->

                <!-- Start Column 4 -->
                <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0">
                    <a class="product-item" href="cart.html">
                        <img src="images/product03.png" class="img-fluid product-thumbnail">
                        <h3 class="product-title">ÁO THUN PHẢN QUANG CAN WE…</h3>
                        <strong class="product-price">140.000đ</strong>

                        <span class="icon-cross">
                            <img src="images/cross.svg" class="img-fluid">
                        </span>
                    </a>
                </div>
                <!-- End Column 4 -->

            </div>
        </div>
    </div>
    <!-- End Product Section -->

    <!-- Start Why Choose Us Section -->
    <div class="why-choose-section">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-6">
                    <h2 class="section-title">Lý Do Chọn Chúng Tôi</h2>
                    <p>Chúng tôi cam kết mang đến những sản phẩm thời trang chất lượng cao cùng dịch vụ khách hàng tận tâm.
                    </p>

                    <div class="row my-5">
                        <div class="col-6 col-md-6">
                            <div class="feature">
                                <div class="icon">
                                    <img src="images/truck.svg" alt="Image" class="imf-fluid">
                                </div>
                                <h3>Giao Hàng Nhanh & Miễn Phí</h3>
                                <p>Giao hàng toàn quốc nhanh chóng và hoàn toàn miễn phí.</p>
                            </div>
                        </div>

                        <div class="col-6 col-md-6">
                            <div class="feature">
                                <div class="icon">
                                    <img src="images/bag.svg" alt="Image" class="imf-fluid">
                                </div>
                                <h3>Mua Sắm Dễ Dàng</h3>
                                <p>Trải nghiệm mua sắm trực tuyến thuận tiện và an toàn.</p>
                            </div>
                        </div>

                        <div class="col-6 col-md-6">
                            <div class="feature">
                                <div class="icon">
                                    <img src="images/support.svg" alt="Image" class="imf-fluid">
                                </div>
                                <h3>Hỗ Trợ 24/7</h3>
                                <p>Đội ngũ hỗ trợ luôn sẵn sàng giải đáp mọi thắc mắc của bạn.</p>
                            </div>
                        </div>

                        <div class="col-6 col-md-6">
                            <div class="feature">
                                <div class="icon">
                                    <img src="images/return.svg" alt="Image" class="imf-fluid">
                                </div>
                                <h3>Đổi Trả Dễ Dàng</h3>
                                <p>Chính sách đổi trả linh hoạt, đảm bảo sự hài lòng tuyệt đối.</p>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-lg-5 position-relative">
                    <div class="img-wrap promo-img">
                        <img src="images/wc.jpg" alt="Thời trang cao cấp" class="img-fluid">
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- End Why Choose Us Section -->

    <!-- Start We Help Section -->
    <div class="we-help-section">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-7 mb-5 mb-lg-0">
                    <div class="imgs-grid">
                        <div class="grid grid-1"><img src="images/img-grid-1.jpg" alt="Untree.co"></div>
                        <div class="grid grid-2"><img src="images/img-grid-2.jpg" alt="Untree.co"></div>
                        <div class="grid grid-3"><img src="images/img-grid-3.jpg" alt="Untree.co"></div>
                    </div>
                </div>
                <div class="col-lg-5 ps-lg-5">
                    <h2 class="section-title mb-4">Khám Phá Phong Cách Thời Trang Của Bạn</h2>
                    <p>Chúng tôi giúp bạn định hình phong cách cá nhân với những bộ trang phục hiện đại, tinh tế và hợp xu
                        hướng nhất.</p>

                    <ul class="list-unstyled custom-list my-4">
                        <li>Chất liệu cao cấp, bền đẹp</li>
                        <li>Thiết kế độc đáo, dẫn đầu xu hướng</li>
                        <li>Mẫu mã đa dạng, phù hợp mọi phong cách</li>
                        <li>Dịch vụ chăm sóc khách hàng chuyên nghiệp</li>
                    </ul>
                    <p><a herf="#" class="btn">Khám phá ngay</a></p>
                </div>
            </div>
        </div>
    </div>
    <!-- End We Help Section -->

    <!-- Start Popular Product -->
    <div class="popular-product">
        <div class="container">
            <div class="row">

                <div class="col-12 col-md-6 col-lg-4 mb-4 mb-lg-0">
                    <div class="product-item-sm d-flex">
                        <div class="thumbnail">
                            <img src="images/img1.jpg" alt="Image" class="img-fluid">
                        </div>
                        <div class="pt-3">
                            <h3>ÁO THUN TAY LỠ SAME SHIT</h3>
                            <p>Thiết kế tinh xảo, mang đến vẻ đẹp cuốn hút và phong cách.</p>
                            <p><a href="#">Xem thêm</a></p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4 mb-4 mb-lg-0">
                    <div class="product-item-sm d-flex">
                        <div class="thumbnail">
                            <img src="images/img2.jpg" alt="Image" class="img-fluid">
                        </div>
                        <div class="pt-3">
                            <h3>CÁO THUN TAY LỠ QUẢ CẦU PLANET</h3>
                            <p>Thiết kế tinh xảo, mang đến vẻ đẹp cuốn hút và phong cách.</p>
                            <p><a href="#">Xem thêm</a></p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4 mb-4 mb-lg-0">
                    <div class="product-item-sm d-flex">
                        <div class="thumbnail">
                            <img src="images/img3.jpg" alt="Image" class="img-fluid">
                        </div>
                        <div class="pt-3">
                            <h3>ÁO THUN TAY LỠ IDONT SLEEP</h3>
                            <p>Thiết kế tinh xảo, mang đến vẻ đẹp cuốn hút và phong cách.</p>
                            <p><a href="#">Xem thêm</a></p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- End Popular Product -->

    <!-- Start Testimonial Slider -->
    <div class="testimonial-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 mx-auto text-center">
                    <h2 class="section-title">Khách Hàng Nói Gì Về Chúng Tôi</h2>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="testimonial-slider-wrap text-center">

                        <div id="testimonial-nav">
                            <span class="prev" data-controls="prev"><span class="fa fa-chevron-left"></span></span>
                            <span class="next" data-controls="next"><span class="fa fa-chevron-right"></span></span>
                        </div>

                        <div class="testimonial-slider">

                            <div class="item">
                                <div class="row justify-content-center">
                                    <div class="col-lg-8 mx-auto">

                                        <div class="testimonial-block text-center">
                                            <blockquote class="mb-5">
                                                <p>&ldquo;Sản phẩm chất lượng vượt trội, thiết kế sang trọng và dịch vụ giao
                                                    hàng nhanh chóng. Tôi rất hài lòng với trải nghiệm mua sắm tại
                                                    đây!&rdquo;</p>
                                            </blockquote>

                                            <div class="author-info">
                                                <div class="author-pic">
                                                    <img src="images/person-1.png" alt="Maria Jones" class="img-fluid">
                                                </div>
                                                <h3 class="font-weight-bold">Maria Jones</h3>
                                                <span class="position d-block mb-3">Khách hàng thân thiết</span>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <!-- END item -->

                            <div class="item">
                                <div class="row justify-content-center">
                                    <div class="col-lg-8 mx-auto">

                                        <div class="testimonial-block text-center">
                                            <blockquote class="mb-5">
                                                <p>&ldquo;Sản phẩm chất lượng vượt trội, thiết kế sang trọng và dịch vụ giao
                                                    hàng nhanh chóng. Tôi rất hài lòng với trải nghiệm mua sắm tại
                                                    đây!&rdquo;</p>
                                            </blockquote>

                                            <div class="author-info">
                                                <div class="author-pic">
                                                    <img src="images/person-1.png" alt="Maria Jones" class="img-fluid">
                                                </div>
                                                <h3 class="font-weight-bold">Maria Jones</h3>
                                                <span class="position d-block mb-3">Khách hàng thân thiết</span>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <!-- END item -->

                            <div class="item">
                                <div class="row justify-content-center">
                                    <div class="col-lg-8 mx-auto">

                                        <div class="testimonial-block text-center">
                                            <blockquote class="mb-5">
                                                <p>&ldquo;Sản phẩm chất lượng vượt trội, thiết kế sang trọng và dịch vụ giao
                                                    hàng nhanh chóng. Tôi rất hài lòng với trải nghiệm mua sắm tại
                                                    đây!&rdquo;</p>
                                            </blockquote>

                                            <div class="author-info">
                                                <div class="author-pic">
                                                    <img src="images/person-1.png" alt="Maria Jones" class="img-fluid">
                                                </div>
                                                <h3 class="font-weight-bold">Maria Jones</h3>
                                                <span class="position d-block mb-3">Khách hàng thân thiết</span>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <!-- END item -->

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Testimonial Slider -->

    <!-- Start Blog Section -->
    <div class="blog-section">
        <div class="container">
            <div class="row mb-5">
                <div class="col-md-6">
                    <h2 class="section-title">Bài Viết Mới Nhất</h2>
                </div>
                <div class="col-md-6 text-start text-md-end">
                    <a href="#" class="more">Xem Tất Cả Bài Viết</a>
                </div>
            </div>

            <div class="row">

                <div class="col-12 col-sm-6 col-md-4 mb-4 mb-md-0">
                    <div class="post-entry">
                        <a href="#" class="post-thumbnail"><img src="images/post-2.jpg" alt="Image" class="img-fluid"></a>
                        <div class="post-content-entry">
                            <h3><a href="#">Mẹo Chọn Trang Phục Công Sở Thanh Lịch</a></h3>
                            <div class="meta">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-4 mb-4 mb-md-0">
                    <div class="post-entry">
                        <a href="#" class="post-thumbnail"><img src="images/post-1.jpg" alt="Image" class="img-fluid"></a>
                        <div class="post-content-entry">
                            <h3><a href="#">Giày Chất Lượng Phù Hợp Với Mọi Công Việc</a></h3>
                            <div class="meta">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-4 mb-4 mb-md-0">
                    <div class="post-entry">
                        <a href="#" class="post-thumbnail"><img src="images/post-3.jpg" alt="Image" class="img-fluid"></a>
                        <div class="post-content-entry">
                            <h3><a href="#">Xu Hướng Thời Trang Thu Đông Năm Nay</a></h3>
                            <div class="meta">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- End Blog Section -->
@endsection