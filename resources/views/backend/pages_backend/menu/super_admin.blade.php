@extends('backend.layouts_backend.master2')

@section('title')
    Super Admin
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin mb-3">
        <div>
            <h4 class="mb-1">Super Admin</h4>
            <p class="text-muted mb-0">Settings and tools only a Super Admin can see and manage.</p>
        </div>
    </div>

    <div class="row">
        {{-- Add any new Super-Admin-only page here, in a card for its area. --}}
        <div class="col-12 mb-3">
            <div class="card">
                <div class="card-header py-2">
                    <h6 class="mb-0"><i class="link-icon" data-feather="code"></i> Developers &amp; integrations</h6>
                </div>
                <div class="card-body py-2">
                    <div class="row g-2">
                        @include('backend.pages_backend.menu.partials.link', [
                            'href' => route('api_access.index'),
                            'label' => 'API Access & Tokens',
                            'icon' => 'key',
                            'tip' => 'Connect a separate front-end and manage API tokens',
                        ])
                        @include('backend.pages_backend.menu.partials.link', [
                            'href' => route('api_docs.index'),
                            'label' => 'API Docs',
                            'icon' => 'book-open',
                            'tip' => 'Every endpoint for reading and submitting data, with example responses',
                        ])
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('extra_styles')
<style>
    .hover-shadow { transition: all 0.2s ease; cursor: pointer; }
    .hover-shadow:hover { box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1) !important; transform: translateY(-1px); }
    .card-header h6 { display: flex; align-items: center; gap: 0.5rem; font-weight: 600; }
</style>
@endsection

@section('extra_scripts')
<script>if (typeof feather !== 'undefined') { feather.replace(); }</script>
@endsection
