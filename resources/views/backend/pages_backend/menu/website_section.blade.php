@extends('backend.layouts_backend.master2')

@section('title')
    {{ $section['label'] }}
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin mb-3">
        <div>
            <h4 class="mb-1">{{ $section['label'] }}</h4>
        </div>
    </div>

    <div class="row">
        <div class="col-12 mb-3">
            <div class="card">
                <div class="card-body py-2">
                    <div class="row g-2">
                        @foreach ($modules as $module)
                            @include('backend.pages_backend.menu.partials.link', [
                                'href' => route($module['route']),
                                'label' => $module['label'],
                                'icon' => $module['icon'],
                            ])
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
