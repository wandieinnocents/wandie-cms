@foreach (['messagesave' => 'success', 'messageupdate' => 'info', 'messagerestore' => 'info', 'messagedelete' => 'danger'] as $key => $tone)
    @if (session($key))
        <div class="alert alert-{{ $tone }} alert-dismissible fade show mb-3" role="alert">
            {{ session($key) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
@endforeach
