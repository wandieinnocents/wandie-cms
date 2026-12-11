@extends('platform.layout')

@section('title', 'Site requests')
@section('subtitle', 'Approve new sites before they are created')

@section('content')
    @php
        $tabs = [
            'awaiting_approval' => 'Awaiting approval',
            'pending' => 'Being created',
            'ready' => 'Ready',
            'email_failed' => 'Email not sent',
            'failed' => 'Failed',
            'rejected' => 'Rejected',
            'all' => 'All',
        ];
    @endphp

    <div class="pf-page-head">
        <div>
            <h1>Site requests</h1>
        </div>
    </div>


    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <nav class="pf-tabs" aria-label="Filter by status">
            @foreach ($tabs as $key => $label)
                @php($count = $key === 'all' ? $counts->sum() : ($counts[$key] ?? 0))
                <a href="{{ route('platform.signups.index', ['status' => $key] + (request('q') ? ['q' => request('q')] : [])) }}" class="{{ $status === $key ? 'active' : '' }}">
                    {{ $label }} <span class="count">{{ $count }}</span>
                </a>
            @endforeach
        </nav>
        <form method="GET" class="pf-search">
            <input type="hidden" name="status" value="{{ $status }}">
            <i data-feather="search"></i>
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search name, email or address">
        </form>
    </div>

    <div class="card pf-card">
        <div class="table-responsive">
            <table class="table pf-table">
                <thead>
                <tr>
                    <th>Requested site</th>
                    <th>Contact</th>
                    <th>Received</th>
                    <th>Status</th>
                    <th class="text-end">{{ $status === 'awaiting_approval' ? 'Decision' : 'Review' }}</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($rows as $signup)
                    <tr>
                        <td>
                            <div class="pf-site">
                                <span class="pf-site-mark">{{ mb_substr($signup->name, 0, 1) }}</span>
                                <div>
                                    <span class="pf-site-name">{{ $signup->name }}</span>
                                    <span class="pf-site-id">{{ $signup->subdomain }}.{{ config('tenancy.central_domains')[0] ?? '' }}@if ($signup->custom_domain) · {{ $signup->custom_domain }}@endif</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div>{{ $signup->admin_name ? $signup->admin_name.' · ' : '' }}{{ $signup->email }}</div>
                            <div class="pf-site-id">
                                @if ($signup->isFromAdmin())
                                    <span class="pf-chip">{{ $signup->source === 'api' ? 'API' : 'Console' }}</span> by {{ $signup->requester?->name ?? 'a removed admin' }}
                                @else
                                    <span class="pf-chip">Sign-up</span> IP {{ $signup->ip_address ?? 'unknown' }}
                                @endif
                            </div>
                        </td>
                        <td class="text-nowrap">
                            <div>{{ $signup->created_at?->format('j M Y, H:i') }}</div>
                            <div class="pf-site-id">{{ $signup->created_at?->diffForHumans() }}</div>
                        </td>
                        <td>
                            @include('platform.partials.status_pill', ['status' => $signup->status])
                            @if ($signup->error && in_array($signup->status, ['failed', 'email_failed'], true))
                                <div class="pf-site-id mt-1" title="{{ $signup->error }}">{{ \Illuminate\Support\Str::limit($signup->error, 70) }}</div>
                            @endif
                        </td>
                        <td class="text-end">
                            @if ($signup->isAwaitingApproval())
                                <div class="d-inline-flex gap-2">
                                    <button type="button" class="btn btn-sm btn-teal" data-bs-toggle="modal" data-bs-target="#approve-{{ $signup->id }}"><i data-feather="check"></i> Approve</button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#reject-{{ $signup->id }}"><i data-feather="x"></i> Reject</button>
                                </div>

                                {{-- Approve --}}
                                <div class="modal fade text-start" id="approve-{{ $signup->id }}" tabindex="-1" aria-labelledby="approve-title-{{ $signup->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form method="POST" action="{{ route('platform.signups.approve', $signup) }}" class="modal-content">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="approve-title-{{ $signup->id }}">Approve {{ $signup->name }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="small text-muted">The site <strong>{{ $signup->subdomain }}</strong> and its database are created in the background (about a minute).
                                                    @if ($signup->isFromAdmin() && ! $signup->send_credentials)
                                                        <strong>{{ $signup->email }}</strong> becomes its Super Admin with the password chosen on the request.
                                                    @else
                                                        The sign-in details are then emailed to <strong>{{ $signup->email }}</strong>.
                                                    @endif
                                                    @if ($signup->custom_domain) The custom domain <strong>{{ $signup->custom_domain }}</strong> is added, waiting for DNS. @endif
                                                </p>
                                                @if ($signup->requested_by && $signup->requested_by === auth('platform')->id())
                                                    <div class="alert alert-warning small py-2">You requested this site yourself. Ideally another platform admin approves it.</div>
                                                @endif
                                                <label class="form-label" for="note-{{ $signup->id }}">Internal note <span class="text-muted fw-normal">(optional)</span></label>
                                                <textarea id="note-{{ $signup->id }}" name="note" class="form-control" rows="2" maxlength="1000" placeholder="e.g. Verified by phone"></textarea>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                                <button class="btn btn-teal"><i data-feather="check"></i> Approve and create site</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                {{-- Reject --}}
                                <div class="modal fade text-start" id="reject-{{ $signup->id }}" tabindex="-1" aria-labelledby="reject-title-{{ $signup->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form method="POST" action="{{ route('platform.signups.reject', $signup) }}" class="modal-content">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="reject-title-{{ $signup->id }}">Reject {{ $signup->name }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="small text-muted">Nothing is created. The address <strong>{{ $signup->subdomain }}</strong> becomes free again.</p>
                                                @if ($signup->isFromAdmin())
                                                    <label class="form-label" for="reason-{{ $signup->id }}">Reason <span class="text-muted fw-normal">(kept on the request; no email is sent)</span></label>
                                                    <textarea id="reason-{{ $signup->id }}" name="reason" class="form-control" rows="3" maxlength="1000"></textarea>
                                                    <input type="hidden" name="notify" value="0">
                                                @else
                                                    <label class="form-label" for="reason-{{ $signup->id }}">Reason <span class="text-muted fw-normal">(sent to {{ $signup->email }})</span></label>
                                                    <textarea id="reason-{{ $signup->id }}" name="reason" class="form-control mb-3" rows="3" maxlength="1000" placeholder="e.g. We could not verify your organisation."></textarea>
                                                    <input type="hidden" name="notify" value="0">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="notify" value="1" id="notify-{{ $signup->id }}" checked>
                                                        <label class="form-check-label" for="notify-{{ $signup->id }}">Email the person (leave unticked for obvious spam)</label>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                                <button class="btn btn-danger"><i data-feather="x"></i> Reject request</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <div class="small">
                                    @if ($signup->reviewed_at)
                                        <div>{{ $signup->reviewer?->name ?? $signup->reviewer?->email ?? 'Platform admin' }}</div>
                                        <div class="pf-site-id">{{ $signup->reviewed_at->format('j M Y, H:i') }}</div>
                                        @if ($signup->review_note)
                                            <div class="pf-site-id fst-italic" title="{{ $signup->review_note }}">“{{ \Illuminate\Support\Str::limit($signup->review_note, 60) }}”</div>
                                        @endif
                                    @else
                                        <span class="text-muted">Before approvals</span>
                                    @endif
                                    @if ($signup->tenant_id)
                                        <a href="{{ route('platform.tenants.show', $signup->tenant_id) }}" class="d-inline-block mt-1">Open site →</a>
                                    @endif
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="pf-empty my-2"><i data-feather="inbox"></i>
                                <p class="mb-0">{{ $status === 'awaiting_approval' ? 'No sign-ups are waiting for approval.' : 'Nothing here.' }}</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($rows->hasPages())
        <div class="mt-3">{{ $rows->links() }}</div>
    @endif
@endsection
