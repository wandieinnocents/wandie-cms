<div class="card">
    <div class="card-body">
        <h6 class="card-title">Project Gallery</h6>
        <div class="row">
            @forelse ($record->images as $image)
                <div class="col-md-3 col-sm-6 mb-3">
                    <a href="{{ $image->file }}" target="_blank" rel="noopener">
                        <img src="{{ $image->file }}" alt="Gallery image {{ $loop->iteration }} of {{ $record->title }}" style="width:100%;height:160px;object-fit:cover;border-radius:4px;">
                    </a>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-3">This project has no gallery images yet.</div>
            @endforelse
        </div>
    </div>
</div>
