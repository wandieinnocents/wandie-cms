@php($host = str_contains($domain, '.') ? $domain : $domain.'.'.$baseDomain)
<a href="{{ request()->getScheme() }}://{{ $host }}" target="_blank" rel="noopener">{{ $host }}</a>
