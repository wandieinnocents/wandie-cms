@extends('frontend.layouts_frontend.master_frontend')

@php
    use App\Http\Controllers\FrontEnd\BlogController;
    $listTitle = $activeCategory ? $activeCategory->name : ($search !== '' ? 'Search results' : 'Latest articles');
@endphp

@section('title', ($activeCategory ? $activeCategory->name.' | ' : '').'Blog | BuildMax Contractors (U) Ltd')
@section('description', $activeCategory && $activeCategory->description ? \Illuminate\Support\Str::limit(strip_tags($activeCategory->description), 160) : 'Building tips, material guides and news from BuildMax Contractors.')
@section('page', 'blog')

@section('content')
@include('frontend.includes_frontend.page_hero', ['page' => 'blog', 'title' => 'Tips & Insights Blog', 'subtitle' => 'Practical building tips, material guides and company news from our engineers and site teams.'])

<section class="section">
  <div class="container">
    <div class="blog-toolbar mb-4">
      <nav class="blog-cats" aria-label="Blog categories">
        <a href="{{ route('blog') }}" class="cat-pill{{ ! $activeCategory ? ' active' : '' }}">All <span class="count">{{ $totalPosts }}</span></a>
        @foreach ($categories as $category)
          <a href="{{ route('blog', ['category' => $category->slug]) }}" class="cat-pill{{ $activeCategory && $activeCategory->id === $category->id ? ' active' : '' }}">{{ $category->name }} <span class="count">{{ $category->posts_count }}</span></a>
        @endforeach
      </nav>
      <form class="blog-search" action="{{ route('blog') }}" method="GET" role="search">
        @if ($activeCategory)<input type="hidden" name="category" value="{{ $activeCategory->slug }}">@endif
        <span class="ic" data-i="search"></span>
        <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Search articles" aria-label="Search articles">
      </form>
    </div>

    <div class="d-flex justify-content-between align-items-baseline mb-3">
      <h2 class="h4 text-capitalize mb-0">{{ $listTitle }}</h2>
      <span class="text-muted small">{{ $posts->total() }} {{ \Illuminate\Support\Str::plural('article', $posts->total()) }}</span>
    </div>

    @if ($posts->isEmpty())
      <div class="empty-state py-5 text-center">
        <div class="empty-icon"><span class="ic" data-i="file"></span></div>
        <h3 class="h5 mt-3">No articles found</h3>
        <p class="text-muted">{{ $search !== '' ? 'Try a different search.' : 'New tips are on the way. Check back soon.' }}</p>
        @if ($search !== '' || $activeCategory)<a href="{{ route('blog') }}" class="btn btn-bm">View all articles</a>@endif
      </div>
    @else
      <div class="row g-4">
        @foreach ($posts as $post)
          <div class="col-md-6 col-lg-4">
            <article class="blog-card h-100">
              <a href="{{ route('blog.show', $post->slug) }}" class="blog-card-img" aria-label="{{ $post->title }}">
                @if ($post->featured_image)
                  <img src="{{ asset($post->featured_image) }}" alt="{{ $post->title }}" loading="lazy">
                @else
                  <span class="blog-card-ph"><span class="ic" data-i="file"></span></span>
                @endif
                @if ($post->is_featured)<span class="product-badge">Featured</span>@endif
              </a>
              <div class="blog-card-body">
                <div class="blog-meta">
                  @if ($post->category)<a href="{{ route('blog', ['category' => $post->category->slug]) }}" class="product-cat">{{ $post->category->name }}</a>@endif
                  @if ($post->published_at)<span>{{ $post->published_at->format('j M Y') }}</span>@endif
                </div>
                <h3 class="blog-card-title"><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
                <p class="blog-card-text">{{ BlogController::summary($post) }}</p>
                <a href="{{ route('blog.show', $post->slug) }}" class="blog-more">Read more <span class="ic" data-i="arrowRight"></span></a>
              </div>
            </article>
          </div>
        @endforeach
      </div>

      @if ($posts->hasPages())
        <nav class="blog-pager mt-5" aria-label="Blog pages">
          @if ($posts->onFirstPage())<span class="btn btn-bm-outline disabled">Newer</span>@else<a href="{{ $posts->previousPageUrl() }}" class="btn btn-bm-outline"><span class="ic" data-i="arrowLeft"></span> Newer</a>@endif
          <span class="text-muted small">Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}</span>
          @if ($posts->hasMorePages())<a href="{{ $posts->nextPageUrl() }}" class="btn btn-bm-outline">Older <span class="ic" data-i="arrowRight"></span></a>@else<span class="btn btn-bm-outline disabled">Older</span>@endif
        </nav>
      @endif
    @endif
  </div>
</section>

@include('frontend.includes_frontend.call_to_actions', ['page' => 'blog'])
@endsection
