@extends('layouts.main')
@section('noidung')
    <div class="untree_co-section product-section before-footer-section">
        <div class="container">
            <div class="row">
                @foreach ($product as $item)
                    <!-- Start Column 1 -->
                    <div class="col-12 col-md-4 col-lg-3 mb-5">
                        <a class="product-item" href="/bt/public/{{ $item->menus->slug }}/{{ $item->slug }}-{{ $item->id }}.html">
                            <img src="{{ $item->img }}" class="img-fluid product-thumbnail">
                            <h3 class="product-title">{{ $item->name }}</h3>
                            <strong class="product-price">{{ $item->price }}</strong>
                            <span class="icon-cross">
                                <img src="images/cross.svg" class="img-fluid">
                            </span>
                        </a>
                    </div>
                    <!-- End Column 1 -->
                @endforeach
            </div>
        </div>
    </div>
@endsection