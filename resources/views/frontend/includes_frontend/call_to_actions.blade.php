{{-- Calls to action managed in the admin (Call To Action), for one website page.
     Usage: @include('frontend.includes_frontend.call_to_actions', ['page' => 'about'])
     Shows every active one for the page, in display order; nothing when there are none
     or when the Call To Action module is switched off. --}}
@php
    $ctaModuleId = (int) config('website_modules.modules.call_to_actions.id');
    $ctas = app(\App\Services\Modules\WebsiteModules::class)->isActive($ctaModuleId)
        ? \App\Models\CallToAction::shownOn($page)->get()
        : collect();
@endphp
@foreach ($ctas as $cta)
  <section class="cta-full" aria-labelledby="cta-{{ $cta->id }}-title">
    <div class="cta-full-bg" style="background-image:url('{{ $cta->background_image ?: frontend_asset('img/gallery/p08.jpg') }}')" aria-hidden="true"></div>
    <div class="container position-relative">
      <div class="row align-items-center g-5 justify-content-center text-center">
        <div class="col-lg-8">
          <h2 class="cta-title" id="cta-{{ $cta->id }}-title">{{ $cta->title }}@if ($cta->subtitle)<br><span>{{ $cta->subtitle }}</span>@endif</h2>
          @if ($cta->description)
            <p class="cta-text mx-auto">{{ $cta->description }}</p>
          @endif
          @if (($cta->button1_text && $cta->button1_url) || ($cta->button2_text && $cta->button2_url))
            <div class="d-flex flex-wrap gap-3 mt-4 justify-content-center">
              @foreach ([1 => 'btn-white', 2 => 'btn-bm-ghost-light'] as $n => $style)
                @php
                    $text = $cta->{'button'.$n.'_text'};
                    $href = \App\Models\CallToAction::href($cta->{'button'.$n.'_url'});
                    $icon = $cta->{'button'.$n.'_icon'};
                    $external = $href && preg_match('#^https?://#i', $href) && ! str_starts_with($href, url('/'));
                @endphp
                @if ($text && $href)
                  <a href="{{ $href }}" class="btn {{ $style }} btn-lg"@if ($external) target="_blank" rel="noopener"@endif>@if ($icon && ($svg = feather_icon($icon)))<span class="ic">{!! $svg !!}</span> @endif{{ $text }}</a>
                @endif
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>
@endforeach
