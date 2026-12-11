<nav class="pf-tabs mb-3" aria-label="Geography levels">
    @foreach ($types as $key => $t)
        <a class="{{ $key === $type ? 'active' : '' }}" href="{{ route('platform.geography.index', $key) }}">{{ $t['label'] }}</a>
    @endforeach
</nav>
