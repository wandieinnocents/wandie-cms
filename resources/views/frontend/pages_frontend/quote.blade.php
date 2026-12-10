@extends('frontend.layouts_frontend.master_frontend')

@section('title', 'Request a Quotation | BuildMax Contractors')
@section('description', 'Convert your selected building materials into a quotation.')
@section('page', 'quote')

@section('content')
<section class="page-hero">
  <div class="container">
    <h1>Request a <span class='text-red'>Quotation</span></h1>
    <p>Tell us about your project or the materials you need, and we'll prepare a quotation for you.</p>
    
  </div>
</section>
<section class="section" id="quotePage">
  <div class="container">
    <div id="quoteBuilder" class="row g-4 justify-content-center">
      <div class="col-lg-8">
        <form id="quoteForm" class="est-card" novalidate>
          <div class="q-step-head"><span class="q-step"><span class="ic" data-i="user"></span></span><div><h2 class="h3 text-capitalize mb-0">Your details</h2><p class="small text-muted mb-0">Fields marked * are required.</p></div></div>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="qName">Full name *</label><input class="form-control" id="qName" required autocomplete="name"><div class="invalid-feedback">Please enter your name.</div></div>
            <div class="col-md-6"><label class="form-label" for="qCompany">Company / Organisation <span class="text-muted fw-normal">(optional)</span></label><input class="form-control" id="qCompany" autocomplete="organization"></div>
            <div class="col-md-6"><label class="form-label" for="qPhone">Phone number *</label><input type="tel" class="form-control" id="qPhone" required pattern="[+0-9 \(\)\-]{9,18}" autocomplete="tel" placeholder="+256 7XX XXX XXX"><div class="invalid-feedback">Enter a valid phone number.</div></div>
            <div class="col-md-6"><label class="form-label" for="qEmail">Email address</label><input type="email" class="form-control" id="qEmail" autocomplete="email" placeholder="you@example.com"><div class="invalid-feedback">Enter a valid email address.</div></div>
            <div class="col-md-6"><label class="form-label" for="qType">What do you need a quote for? *</label>
              <select class="form-select" id="qType" required>
                <option value="">Choose one…</option>
                <option>Supply of building materials</option>
                @foreach (app(\App\Services\Website\Site\FrontendContent::class)->services() as $service)
                <option>{{ $service['title'] }}</option>
                @endforeach
                <option>Other</option>
              </select><div class="invalid-feedback">Please choose an option.</div></div>
            <div class="col-md-6"><label class="form-label" for="qLocation">Site location</label><input class="form-control" id="qLocation" placeholder="e.g. Kisaasi, Kampala"></div>
            <div class="col-md-6"><label class="form-label" for="qBudget">Estimated budget <span class="text-muted fw-normal">(optional)</span></label><input class="form-control" id="qBudget" placeholder="e.g. UGX 50,000,000"></div>
            <div class="col-md-6"><label class="form-label" for="qDate">Preferred start / delivery date <span class="text-muted fw-normal">(optional)</span></label><input type="date" class="form-control" id="qDate"></div>
            <div class="col-12"><label class="form-label" for="qNotes">Describe your project or the materials you need *</label>
              <textarea class="form-control" id="qNotes" rows="6" required placeholder="e.g. Roofing materials for a 3-bedroom bungalow: about 120 iron sheets G28, ridge caps, nails and timber. Delivery to Kataba."></textarea>
              <div class="invalid-feedback">Please describe what you need.</div></div>
          </div>
          <div class="q-export-note mt-4">
            <div class="q-export-title"><span class="ic" data-i="checkCircle"></span> After you generate your quotation, you can:</div>
            <div class="q-export-list">
              <span class="q-export"><span class="qe-ic"><span class="ic" data-i="file"></span></span><span><strong>Print or save as PDF</strong><small>Keep a copy for your records</small></span></span>
              <span class="q-export wa"><span class="qe-ic"><span class="ic" data-i="chat"></span></span><span><strong>Send via WhatsApp</strong><small>Straight to our team</small></span></span>
              <span class="q-export"><span class="qe-ic"><span class="ic" data-i="mail"></span></span><span><strong>Send by email</strong><small>Opens in your email app</small></span></span>
            </div>
          </div>
          <button type="submit" class="btn btn-bm btn-lg w-100 mt-4"><span class="ic" data-i="file"></span> Generate Quotation</button>
          <p class="small text-muted mt-3 mb-0">Our team will review your request and confirm prices, availability and delivery. Quotations are valid for 14 days.</p>
        </form>
      </div>
      <div class="col-lg-4">
        <div class="help-card mb-4">
          <h6>Prefer to talk?</h6>
          <p>Call or WhatsApp our team and we'll help you put your quotation together.</p>
          <a href="#" data-wa="Hello BuildMax, I'd like help with a quotation." target="_blank" rel="noopener" class="d-inline-flex align-items-center gap-2"><span class="ic" data-i="phone"></span><span data-cfg="phone"></span></a>
        </div>
        <div class="side-card">
          <h6>What happens next</h6>
          <ul class="timeline small mb-0">
            <li class="done"><span class="dot"><span class="ic" data-i="file"></span></span><strong>Send your request</strong><span>Generate your quotation, then send it by WhatsApp or email, or save it as a PDF.</span></li>
            <li><span class="dot"><span class="ic" data-i="phone"></span></span><strong>We call you</strong><span>We confirm details and visit the site if needed.</span></li>
            <li><span class="dot"><span class="ic" data-i="checkCircle"></span></span><strong>Receive your quotation</strong><span>A priced quotation with timelines and delivery.</span></li>
          </ul>
        </div>
      </div>
    </div>

    <div id="quoteDoc" class="d-none">
      <div class="quote-actions d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center gap-2"><span class="ty-ok"><span class="ic" data-i="checkCircle"></span></span><strong>Your quotation request is ready.</strong></div>
        <div class="d-flex flex-wrap gap-2">
          <button class="btn btn-bm-outline" id="qdPrint"><span class="ic" data-i="file"></span> Print / Save PDF</button>
          <a class="btn btn-whatsapp" id="qdWhatsapp" href="#" target="_blank" rel="noopener"><span class="ic" data-i="chat"></span> Send via WhatsApp</a>
          <a class="btn btn-bm-dark" id="qdEmail" href="#"><span class="ic" data-i="mail"></span> Email</a>
        </div>
      </div>
      <div class="quote-sheet" id="qdBody"></div>
    </div>
  </div>
</section>
@endsection
