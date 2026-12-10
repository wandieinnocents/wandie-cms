{{-- Page banner. Uses the page's Hero Section from the admin when it is active, otherwise the
     title and subtitle passed in. The last word of the title is highlighted.
     Usage: @include('frontend.includes_frontend.page_hero', ['page' => 'about', 'title' => 'About Us', 'subtitle' => '...']) --}}
@php
    $heroModuleId = (int) config('website_modules.modules.page_heroes.id');
    $hero = app(\App\Services\Modules\WebsiteModules::class)->isActive($heroModuleId) ? \App\Models\PageHero::forPage($page) : null;
    $heroTitle = trim((string) ($hero->title ?? $title ?? ''));
    $heroSubtitle = $hero ? $hero->subtitle : ($subtitle ?? null);
    $heroImage = $hero->image ?? null;
    $words = preg_split('/\s+/', $heroTitle);
    $lastWord = count($words) > 1 ? array_pop($words) : null;
@endphp
<section class="page-hero{{ $heroImage ? ' has-photo' : '' }}"@if ($heroImage) style="--page-hero-photo:url('{{ $heroImage }}')"@endif>
  <div class="container">
    <h1>{{ implode(' ', $words) }}@if ($lastWord) <span class="text-red">{{ $lastWord }}</span>@endif</h1>
    @if ($heroSubtitle)
      <p>{{ $heroSubtitle }}</p>
    @endif
  </div>
</section>
