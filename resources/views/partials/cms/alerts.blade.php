@if (session('messagesave'))
    <div class="alert alert-success alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
        <i class="mdi mdi-check-all label-icon"></i>
        {{ session('messagesave') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('messageupdate'))
    <div class="alert alert-info alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
        <i class="mdi mdi-check-all label-icon"></i>
        {{ session('messageupdate') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('messagedelete'))
    <div class="alert alert-danger alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
        <i class="mdi mdi-block-helper label-icon"></i>
        {{ session('messagedelete') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('messagedelete_error'))
    <div class="alert alert-warning alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
        <i class="mdi mdi-alert label-icon"></i>
        {{ session('messagedelete_error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
