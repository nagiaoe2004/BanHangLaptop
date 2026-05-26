@extends('layouts.front')

@section('title', $post->title.' — LaptopAZ.vn')

@section('content')
    <nav class="breadcrumbs">
        <a href="{{ route('front.home') }}">Trang chủ</a>
        <span>/</span>
        <a href="{{ route('front.news.index') }}">Tin tức</a>
        <span>/</span>
        <span>{{ \Illuminate\Support\Str::limit($post->title, 40) }}</span>
    </nav>

    <article class="news-article">
        <header class="news-article-head">
            <h1>{{ $post->title }}</h1>
            @if($post->published_at)
                <p class="news-meta">Đăng ngày {{ $post->published_at->format('d/m/Y H:i') }}
                    @if($post->author)
                        — {{ $post->author->name }}
                    @endif
                </p>
            @endif
        </header>
        @if($post->thumbnail)
            <div class="news-hero-img">
                <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="">
            </div>
        @endif
        @if($post->video_url)
            <div class="news-video">
                <a href="{{ $post->video_url }}" target="_blank" rel="noopener">Xem video (mở tab mới)</a>
            </div>
        @endif
        <div class="article-content">
            {!! $post->content !!}
        </div>
    </article>

    @if($latest->isNotEmpty())
        <h2 class="section-title section-title-sub">Bài viết khác</h2>
        <ul class="news-side-list">
            @foreach($latest as $p)
                <li><a href="{{ route('front.news.show', $p) }}">{{ $p->title }}</a></li>
            @endforeach
        </ul>
    @endif
@endsection
