<ul class="nav nav-pills mb-3 flex-wrap">
    @foreach ($types as $key => $t)
        <li class="nav-item">
            <a class="nav-link {{ $key === $type ? 'active bg-dark' : 'link-dark' }}" href="{{ route('platform.geography.index', $key) }}">{{ $t['label'] }}</a>
        </li>
    @endforeach
</ul>
