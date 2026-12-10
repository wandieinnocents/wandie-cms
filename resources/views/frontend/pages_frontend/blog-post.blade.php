@extends('frontend.layouts_frontend.master_frontend')

@php use App\Http\Controllers\FrontEnd\BlogController; @endphp

@section('title', $post->title.' | BuildMax Blog')
@section('description', BlogController::summary($post, 160))
@section('og_type', 'article')
@if ($post->featured_image)
@section('og_image', asset($post->featured_image))
@endif
@section('page', 'blog-post')

@section('content')
<section class="post-hero{{ $post->featured_image ? ' has-photo' : '' }}"@if ($post->featured_image) style="--post-photo:url('{{ asset($post->featured_image) }}')"@endif>
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-3">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('blog') }}">Blog</a></li>
        @if ($post->category)<li class="breadcrumb-item"><a href="{{ route('blog', ['category' => $post->category->slug]) }}">{{ $post->category->name }}</a></li>@endif
      </ol>
    </nav>
    <h1>{{ $post->title }}</h1>
    <div class="post-meta">
      @if ($post->published_at)<span><span class="ic" data-i="clock"></span> {{ $post->published_at->format('j F Y') }}</span>@endif
      <span>{{ $readMinutes }} min read</span>
      @php $authorName = $post->author ? trim(($post->author->first_name ?? '').' '.($post->author->last_name ?? '')) : ''; @endphp
      @if ($authorName !== '')<span>By {{ $authorName }}</span>@endif
    </div>
  </div>
</section>

<section class="section pt-5">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-8">
        <article class="post-body">
          @if ($post->featured_image)
            <img class="post-cover" src="{{ asset($post->featured_image) }}" alt="{{ $post->title }}">
          @endif
          @if ($post->excerpt)<p class="post-lead">{{ $post->excerpt }}</p>@endif
          {!! $body !!}
        </article>

        <div class="post-share">
          <strong>Share this article</strong>
          <div class="share-row" data-share data-share-title="{{ $post->title }}"></div>
        </div>

        @if ($related->isNotEmpty())
          <h2 class="h4 text-capitalize mt-5 mb-3">Keep reading</h2>
          <div class="row g-3">
            @foreach ($related as $item)
              <div class="col-md-4">
                <a href="{{ route('blog.show', $item->slug) }}" class="related-post">
                  @if ($item->featured_image)<img src="{{ asset($item->featured_image) }}" alt="" loading="lazy">@endif
                  <span class="product-cat">{{ $item->category->name ?? 'Blog' }}</span>
                  <strong>{{ $item->title }}</strong>
                </a>
              </div>
            @endforeach
          </div>
        @endif
      </div>

      <aside class="col-lg-4">
        <div class="blog-side">
          <form class="blog-search mb-4" action="{{ route('blog') }}" method="GET" role="search">
            <span class="ic" data-i="search"></span>
            <input type="search" name="q" class="form-control" placeholder="Search articles" aria-label="Search articles">
          </form>

          @if ($categories->isNotEmpty())
            <h3 class="side-title">Categories</h3>
            <ul class="side-cats">
              @foreach ($categories as $category)
                <li><a href="{{ route('blog', ['category' => $category->slug]) }}"{!! $post->blog_category_id === $category->id ? ' class="active"' : '' !!}>{{ $category->name }} <span>{{ $category->posts_count }}</span></a></li>
              @endforeach
            </ul>
          @endif

          @if ($recent->isNotEmpty())
            <h3 class="side-title mt-4">Recent articles</h3>
            <ul class="side-recent">
              @foreach ($recent as $item)
                <li><a href="{{ route('blog.show', $item->slug) }}">{{ $item->title }}</a>@if ($item->published_at)<small>{{ $item->published_at->format('j M Y') }}</small>@endif</li>
              @endforeach
            </ul>
          @endif

          <div class="side-cta mt-4">
            <strong>Need materials or advice?</strong>
            <p>Talk to our team on WhatsApp for prices and delivery.</p>
            <a href="#" class="btn btn-whatsapp w-100" data-wa="Hello BuildMax, I read your article &quot;{{ $post->title }}&quot; and have a question." target="_blank" rel="noopener"><span class="ic" data-i="chat"></span> Chat on WhatsApp</a>
          </div>
        </div>
      </aside>
    </div>
  </div>
</section>
@endsection
