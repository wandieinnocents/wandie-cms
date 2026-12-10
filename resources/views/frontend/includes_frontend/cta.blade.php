{{-- Call to action band shared by the home and about pages.
     Pass ['centered' => true] for the short, centred version without the kicker and the contact panel. --}}
@php
    $centered = $centered ?? false;
    // Homepage Call To Action from the admin (Homepage > Call To Action); nothing is shown without one.
    $ctaModuleOn = app(\App\Services\Modules\WebsiteModules::class)->isActive((int) config('website_modules.modules.call_to_actions.id'));
    $homeCta = $ctaModuleOn ? \App\Models\CallToAction::shownOn('home')->first() : null;
    $ctaTitle = $homeCta->title ?? null;
    $ctaSubtitle = $homeCta->subtitle ?? null;
    $ctaText = $homeCta->description ?? null;
    $ctaImage = ($homeCta->background_image ?? null) ?: frontend_asset('img/gallery/p08.jpg');
    $ctaButtons = $homeCta
        ? collect([1, 2])->map(fn ($n) => [
            'text' => $homeCta->{'button'.$n.'_text'},
            'url' => \App\Models\CallToAction::href($homeCta->{'button'.$n.'_url'}), 'svg' => feather_icon($homeCta->{'button'.$n.'_icon'}), 'icon' => null,
        ])->all()
        : [];
@endphp
@if ($homeCta)
<section class="cta-full" aria-labelledby="ctaTitle">
  <div class="cta-full-bg" style="background-image:url('{{ $ctaImage }}')" role="img" aria-label="Two-storey residence built by BuildMax Contractors"></div>
  <div class="container position-relative">
    <div class="row align-items-center g-5 {{ $centered ? 'justify-content-center text-center' : '' }}">
      <div class="{{ $centered ? 'col-lg-8' : 'col-lg-7' }}">
        @unless ($centered)
          <span class="cta-kicker"><span class="ic" data-i="hardhat"></span> Design · Build · Supply</span>
        @endunless
        <h2 class="cta-title" id="ctaTitle">{{ $ctaTitle }}@if ($ctaSubtitle)<br><span>{{ $ctaSubtitle }}</span>@endif</h2>
        @if ($ctaText)
        <p class="cta-text {{ $centered ? 'mx-auto' : '' }}">{{ $ctaText }}</p>
        @endif
        <div class="d-flex flex-wrap gap-3 mt-4 {{ $centered ? 'justify-content-center' : '' }}">
          @foreach ($ctaButtons as $i => $button)
            @if ($button['text'] && $button['url'])
              <a href="{{ $button['url'] }}" class="btn {{ $i === 0 ? 'btn-white' : 'btn-bm-ghost-light' }} btn-lg">@if ($button['svg'])<span class="ic">{!! $button['svg'] !!}</span> @elseif ($button['icon'])<span class="ic" data-i="{{ $button['icon'] }}"></span> @endif{{ $button['text'] }}</a>
            @endif
          @endforeach
        </div>
      </div>
      @unless ($centered)
        <div class="col-lg-5">
          <div class="cta-contact">
            <div class="cta-contact-title">Talk to our team today</div>
            <a class="cta-line" href="tel:+256772935519"><span class="cta-ic"><span class="ic" data-i="phone"></span></span><span><small>Call us</small><strong data-cfg="phone"></strong></span></a>
            <a class="cta-line" href="#" data-wa="Hello BuildMax, I'm planning a project." target="_blank" rel="noopener"><span class="cta-ic wa"><span class="ic" data-i="chat"></span></span><span><small>WhatsApp</small><strong>Chat with us now</strong></span></a>
            <a class="cta-line" href="mailto:buildmaxcontractorsltd@gmail.com"><span class="cta-ic"><span class="ic" data-i="mail"></span></span><span><small>Email</small><strong data-cfg="email" class="text-break"></strong></span></a>
            <div class="cta-hours"><span class="ic" data-i="clock"></span> <span data-cfg="hours"></span></div>
          </div>
        </div>
      @endunless
    </div>
  </div>
</section>
@endif
