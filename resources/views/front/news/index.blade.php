@extends('layouts.front')

@section('title', 'Tin công nghệ — LaptopAZ.vn')

@section('content')
    <nav class="breadcrumbs">
        <a href="{{ route('front.home') }}">Trang chủ</a>
        <span>/</span>
        <span>Tin tức</span>
    </nav>

    <h1 class="page-heading">Tin công nghệ</h1>

    <div class="product-grid news-grid">
        @forelse($posts as $post)
            <a href="{{ route('front.news.show', $post) }}" class="product-card-link">
                <article class="product-card">
                    @if($post->thumbnail)
                        <div class="thumb thumb-photo" style="height:140px"><img src="{{ asset('storage/' . $post->thumbnail) }}" alt=""></div>
                    @else
                        <div class="thumb" style="height:140px">Tin tức</div>
                    @endif
                    <div class="product-name">{{ $post->title }}</div>
                    @if($post->published_at)
                        <div class="news-date">{{ $post->published_at->format('d/m/Y') }}</div>
                    @endif
                </article>
            </a>
        @empty
            <article class="product-card" style="grid-column: 1 / -1;">Chưa có bài viết.</article>
        @endforelse
    </div>

    <div class="pagination-wrap">{{ $posts->links() }}</div>
@endsection
