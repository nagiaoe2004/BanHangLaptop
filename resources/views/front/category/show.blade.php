@extends('layouts.front')

@section('title', $category->name.' — LaptopAZ.vn')

@section('content')
    <nav class="breadcrumbs">
        <a href="{{ route('front.home') }}">Trang chủ</a>
        <span>/</span>
        @if($category->parent)
            <a href="{{ route('front.category.show', $category->parent) }}">{{ $category->parent->name }}</a>
            <span>/</span>
        @endif
        <span>{{ $category->name }}</span>
    </nav>

    <h1 class="page-heading">{{ $category->name }}</h1>
    @if($category->children->isNotEmpty())
        <div class="subcategory-pills">
            @foreach($category->children as $child)
                <a href="{{ route('front.category.show', $child) }}" class="pill">{{ $child->name }}</a>
            @endforeach
        </div>
    @endif

    <div class="product-grid">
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
                    <div class="price">
                        {{ number_format($product->discount_price ?? $product->base_price) }} đ
                        @if($product->discount_price)
                            <span class="old-price">{{ number_format($product->base_price) }} đ</span>
                        @endif
                    </div>
                </article>
            </a>
        @empty
            <article class="product-card" style="grid-column: 1 / -1;">Chưa có sản phẩm trong danh mục này.</article>
        @endforelse
    </div>

    <div class="pagination-wrap">{{ $products->links() }}</div>
@endsection
