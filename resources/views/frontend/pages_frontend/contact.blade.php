@extends('frontend.layouts_frontend.master_frontend')

@section('title', 'Contact Us | BuildMax Contractors (U) Ltd')
@section('description', 'Contact BuildMax Contractors for orders, quotations and site visits.')
@section('page', 'contact')

@section('content')
@include('frontend.includes_frontend.page_hero', ['page' => 'contact', 'title' => 'Contact Us', 'subtitle' => 'Our team is ready to help with orders, quotations and site visits.'])

@php
    // Contact details from Website Settings and Contact Information.
    $cfg = app(\App\Services\Website\Site\FrontendContent::class)->siteConfig();
    $phones = array_values(array_filter(array_map('trim', explode('/', $cfg['phone']))));
    $telHref = $phones ? 'tel:'.preg_replace('/[^0-9+]/', '', $phones[0]) : null;
    $waHref = $cfg['whatsapp'] ? 'https://wa.me/'.$cfg['whatsapp'].'?text='.rawurlencode('Hello BuildMax, I would like to ask about ') : null;
    $mailHref = $cfg['email'] ? 'mailto:'.$cfg['email'] : null;
    $mapSrc = $cfg['mapEmbed'] ?: ($cfg['address'] ? 'https://www.google.com/maps?q='.rawurlencode($cfg['address']).'&output=embed' : null);
    $directions = $cfg['address'] ? 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($cfg['address']) : null;
    $quickLinks = array_filter([
        $telHref ? ['href' => $telHref, 'icon' => 'phone', 'label' => 'Call us', 'value' => $phones[0], 'action' => 'Call now', 'external' => false] : null,
        $waHref ? ['href' => $waHref, 'icon' => 'chat', 'label' => 'WhatsApp', 'value' => $cfg['whatsappDisplay'], 'action' => 'Start a chat', 'external' => true] : null,
        $mailHref ? ['href' => $mailHref, 'icon' => 'mail', 'label' => 'Email us', 'value' => $cfg['email'], 'action' => 'Write an email', 'external' => false] : null,
    ]);
@endphp

@if ($quickLinks)
<section class="ct-quick">
  <div class="container">
    <div class="row g-3 g-lg-4 justify-content-center">
      @foreach ($quickLinks as $link)
      <div class="col-md-4">
        <a class="ct-quick-card" href="{{ $link['href'] }}"@if ($link['external']) target="_blank" rel="noopener"@endif>
          <span class="ct-quick-icon"><span class="ic" data-i="{{ $link['icon'] }}"></span></span>
          <span class="ct-quick-text">
            <span class="ct-quick-label">{{ $link['label'] }}</span>
            <strong class="text-break">{{ $link['value'] }}</strong>
            <span class="ct-quick-action">{{ $link['action'] }} <span class="ic" data-i="arrowRight"></span></span>
          </span>
        </a>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

<section class="section ct-main">
  <div class="container">
    <div class="row g-4 g-xl-5 align-items-stretch">
      <div class="col-lg-5">
        <aside class="ct-office h-100">
          <span class="eyebrow">Get In Touch</span>
          <h2 class="ct-office-title">Visit Our <span>Office</span></h2>
          <p class="ct-office-lead">Talk to our engineers about a new build, a renovation or a materials order. We're happy to visit your site.</p>

          <ul class="ct-details">
            @if ($cfg['address'])
            <li><span class="ct-details-icon"><span class="ic" data-i="pin"></span></span><div><small>Head office</small><span>{{ $cfg['address'] }}</span></div></li>
            @endif
            @if ($cfg['hours'])
            <li><span class="ct-details-icon"><span class="ic" data-i="clock"></span></span><div><small>Opening hours</small><span>{{ $cfg['hours'] }}</span></div></li>
            @endif
            @if ($cfg['phone'])
            <li><span class="ct-details-icon"><span class="ic" data-i="phone"></span></span><div><small>Phone</small><span>{{ $cfg['phone'] }}</span></div></li>
            @endif
            @if ($cfg['email'])
            <li><span class="ct-details-icon"><span class="ic" data-i="mail"></span></span><div><small>Email</small><span class="text-break">{{ $cfg['email'] }}</span></div></li>
            @endif
          </ul>

          <div class="ct-next">
            <h3>What happens next</h3>
            <ol>
              <li>We read your message and assign it to the right person.</li>
              <li>We call or email you back, usually within one working day.</li>
              <li>If needed, we arrange a site visit or prepare a quotation.</li>
            </ol>
          </div>

          @if ($cfg['social'])
          <div class="ct-follow"><small>Follow us</small><div class="social-row" data-social></div></div>
          @endif
        </aside>
      </div>

      <div class="col-lg-7">
        {{-- Saved as a Contact Inquiry (Engagement > Contact Inquiries). --}}
        <form id="contactForm" class="ct-form h-100" action="{{ route('contact.store') }}" method="POST" novalidate>
          <div class="ct-form-head">
            <span class="eyebrow">Send A Message</span>
            <h2 class="section-title mb-2">How Can We <span>Help?</span></h2>
            <p class="text-muted mb-0">Tell us a little about what you need and we'll get back to you. Fields marked <span class="text-red">*</span> are required.</p>
          </div>

          <div class="alert alert-success d-none" id="contactSent" role="status">
            <strong>Thank you.</strong> Your message has been received and our team will get back to you shortly.
          </div>
          <div class="alert alert-danger d-none" id="contactError" role="alert"></div>
          {{-- Left empty by people; automated senders fill it in. --}}
          <div class="d-none" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

          <div class="row g-3" id="contactFields">
            <div class="col-md-6"><label class="form-label" for="cName">Full name <span class="text-red">*</span></label><input class="form-control" id="cName" name="name" required autocomplete="name" placeholder="Your full name"><div class="invalid-feedback">Please enter your name.</div></div>
            <div class="col-md-6"><label class="form-label" for="cPhone">Phone number <span class="text-red">*</span></label><input type="tel" class="form-control" id="cPhone" name="phone" required pattern="[+0-9 \(\)\-]{9,18}" autocomplete="tel" placeholder="+256 7XX XXX XXX"><div class="invalid-feedback">Please enter a valid phone number.</div></div>
            <div class="col-md-6"><label class="form-label" for="cEmail">Email address</label><input type="email" class="form-control" id="cEmail" name="email" autocomplete="email" placeholder="you@example.com"><div class="invalid-feedback">Please enter a valid email address.</div></div>
            <div class="col-md-6"><label class="form-label" for="cSubject">Subject <span class="text-red">*</span></label>
              <select class="form-select" id="cSubject" name="subject" required>
                <option value="">Choose one…</option>
                @foreach (\App\Services\Website\Engagement\ContactInquiryService::SUBJECTS as $subject)
                <option>{{ $subject }}</option>
                @endforeach
              </select><div class="invalid-feedback">Please choose a subject.</div></div>
            <div class="col-12"><label class="form-label" for="cMessage">Message <span class="text-red">*</span></label><textarea class="form-control" id="cMessage" name="message" rows="6" required placeholder="Describe your project, order or question…"></textarea><div class="invalid-feedback">Please write your message.</div></div>
            <div class="col-12 ct-form-foot">
              <p class="ct-privacy"><span class="ic" data-i="lock"></span> We only use your details to reply to you.</p>
              <button type="submit" class="btn btn-bm btn-lg" id="contactSubmit">Send Message <span class="ic" data-i="arrowRight"></span></button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

@if ($mapSrc)
<section class="ct-map">
  <iframe src="{{ $mapSrc }}" title="Map showing our office" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
  @if ($directions)
  <div class="container ct-map-overlay">
    <div class="ct-map-card">
      <span class="ct-details-icon"><span class="ic" data-i="pin"></span></span>
      <div><small>Find us</small><strong>{{ $cfg['address'] }}</strong></div>
      <a href="{{ $directions }}" class="btn btn-bm btn-sm" target="_blank" rel="noopener">Get directions</a>
    </div>
  </div>
  @endif
</section>
@endif
@endsection

@push('scripts')
<script>
  (function () {
    var form = document.getElementById('contactForm');
    if (!form) return;
    var sent = document.getElementById('contactSent');
    var failed = document.getElementById('contactError');
    var button = document.getElementById('contactSubmit');
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      sent.classList.add('d-none');
      failed.classList.add('d-none');
      if (!form.checkValidity()) { form.classList.add('was-validated'); return; }
      var token = document.querySelector('meta[name="csrf-token"]');
      var body = {};
      new FormData(form).forEach(function (value, key) { body[key] = value; });
      button.disabled = true;
      fetch(form.action, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token ? token.content : '' },
        body: JSON.stringify(body)
      }).then(function (res) {
        return res.json().catch(function () { return {}; }).then(function (data) { return { ok: res.ok, status: res.status, data: data }; });
      }).then(function (r) {
        if (!r.ok) {
          var errors = r.data && r.data.errors ? Object.keys(r.data.errors).map(function (k) { return r.data.errors[k][0]; }) : [];
          throw new Error(errors.length ? errors.join(' ') : (r.status === 429 ? 'Too many messages. Please wait a minute and try again.' : 'Your message could not be sent. Please try again or call us.'));
        }
        form.reset();
        form.classList.remove('was-validated');
        sent.classList.remove('d-none');
        sent.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }).catch(function (err) {
        failed.textContent = err && err.message ? err.message : 'Your message could not be sent. Please try again or call us.';
        failed.classList.remove('d-none');
        failed.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }).then(function () { button.disabled = false; });
    });
  })();
</script>
@endpush
