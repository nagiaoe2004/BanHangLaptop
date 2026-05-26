@extends('layouts.front')

@section('title', ($q !== '' ? 'Tìm: '.$q.' — ' : 'Tìm kiếm — ').'LaptopAZ.vn')

@section('content')
    <nav class="breadcrumbs">
        <a href="{{ route('front.home') }}">Trang chủ</a>
        <span>/</span>
        <span>Tìm kiếm</span>
    </nav>

    <h1 class="page-heading">Kết quả tìm kiếm</h1>
    <form method="get" action="{{ route('front.search') }}" class="search-inline">
        <input type="text" name="q" value="{{ $q }}" placeholder="Nhập tên sản phẩm…">
        <button type="submit" class="btn-inline">Tìm</button>
    </form>

    @if($q === '')
        <p class="muted">Nhập từ khóa để tìm laptop và linh kiện.</p>
    @endif

    <div class="product-grid" style="margin-top:16px;">
        @forelse($products as $product)
            @php
                $pimg = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
            @endphp
            <a href="{{ route('front.product.show', $product) }}" class="product-card-link">
                <article class="product-card">
                    @if($pimg)
                        <div class="thumb thumb-photo"><img src="{{ asset('storage/' . $pimg->image_path) }}" alt=""></div>
                    @else
                        <div class="thumb">Ảnh sản phẩm</div>
                    @endif
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="price">{{ number_format($product->discount_price ?? $product->base_price) }} đ</div>
                </article>
            </a>
        @empty
            @if($q !== '')
                <article class="product-card" style="grid-column: 1 / -1;">Không tìm thấy sản phẩm phù hợp.</article>
            @endif
        @endforelse
    </div>

    @if($products->hasPages())
        <div class="pagination-wrap">{{ $products->links() }}</div>
    @endif
@endsection
