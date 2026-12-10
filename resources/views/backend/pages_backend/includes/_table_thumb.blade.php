{{-- Small image thumbnail for list tables. Props: $src (stored image URL or null), $alt. --}}
@if (! empty($src))
    <a href="{{ asset($src) }}" target="_blank" rel="noopener">
        <img src="{{ asset($src) }}" alt="{{ $alt ?? '' }}"
            onerror="this.src='{{ asset('assets/backend_assets/assets/images/nodata/missing.png') }}';"
            style="width:48px;height:48px;object-fit:cover;border-radius:6px;border:1px solid #ddd;">
    </a>
@else
    <span class="text-muted">No image</span>
@endif
