{{--
    A site's API tokens (never the secret part).
    $tokens: ApiAccessService::tokens(); $revokeUrl: fn (int $id) => url; $method: DELETE or POST
--}}
<div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
        <thead>
        <tr>
            <th>Name</th>
            <th>Owner</th>
            <th>Access</th>
            <th>Last used</th>
            <th>Expires</th>
            <th class="text-end">Revoke</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($tokens as $token)
            <tr>
                <td class="fw-bold">{{ $token['name'] }}</td>
                <td>{{ $token['owner'] }}</td>
                <td><span class="badge bg-light text-dark border">{{ $token['scope'] }}</span></td>
                <td>{{ $token['last_used_at']?->diffForHumans() ?? 'Never' }}</td>
                <td>
                    @if ($token['expired'])
                        <span class="badge bg-danger">Expired</span>
                    @else
                        {{ $token['expires_at']?->format('j M Y') ?? 'Never' }}
                        @if ($token['expiring_soon'])<span class="badge bg-warning text-dark ms-1">Expiring soon</span>@endif
                    @endif
                </td>
                <td class="text-end">
                    <form method="POST" action="{{ $revokeUrl($token['id']) }}" class="d-inline js-swal-confirm" data-confirm="Revoke this token? Apps using it stop working."
                          data-swal-title="Revoke token?" data-swal-text="Apps using &quot;{{ $token['name'] }}&quot; will stop working." data-swal-confirm="Revoke">
                        @csrf
                        @if (($method ?? 'DELETE') === 'DELETE') @method('DELETE') @endif
                        <button class="btn btn-sm btn-outline-danger">Revoke</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No tokens yet. Public content works without one.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
