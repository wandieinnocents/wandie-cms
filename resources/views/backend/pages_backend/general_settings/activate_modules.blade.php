@extends('backend.layouts_backend.master2')

@section('title')
Active Modules
@endsection

@section('extra_styles')
    <style>
        .am-head { gap: 1rem; }
        .am-count { display: inline-flex; align-items: center; gap: .4rem; padding: .35rem .8rem; border-radius: 50px; background: rgba(101, 113, 255, .1); color: #6571ff; font-weight: 600; font-size: .85rem; }


        .am-tile { display: flex; align-items: center; gap: .85rem; height: 100%; margin: 0; padding: .9rem 1rem; border: 1px solid #e9ecef; border-radius: 10px; background: #fff; cursor: pointer; transition: border-color .2s, box-shadow .2s, background-color .2s, opacity .2s; }
        .am-tile:hover { border-color: #c5cbff; box-shadow: 0 4px 14px rgba(13, 20, 39, .06); }
        .am-icon { flex-shrink: 0; width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; background: #f1f2f6; color: #7987a1; transition: background-color .2s, color .2s; }
        .am-icon svg { width: 19px; height: 19px; }
        .am-text { flex-grow: 1; min-width: 0; line-height: 1.25; }
        .am-label { display: block; font-weight: 600; color: #000; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .am-tile .form-switch { margin: 0; padding-left: 2.6em; }
        .am-tile .form-check-input { width: 2.4em; height: 1.3em; margin-left: -2.6em; cursor: pointer; }

        .am-tile.is-on { border-color: #c5cbff; background: rgba(101, 113, 255, .04); }
        .am-tile.is-on .am-icon { background: #6571ff; color: #fff; }
        .am-tile:not(.is-on) .am-label { color: #7987a1; }

        .am-savebar { position: sticky; bottom: 0; z-index: 5; margin: 0 -1.5rem -1.5rem; padding: .9rem 1.5rem; background: rgba(255, 255, 255, .95); border-top: 1px solid #e9ecef; backdrop-filter: blur(6px); }
        .am-unsaved { font-size: .85rem; color: #ff9f43; font-weight: 600; }
    </style>
@endsection

@section('content')
    @php
        $total = $toggles->count();
        $onCount = $toggles->where('active', true)->count();
    @endphp

    <form action="{{ route('settings.store_activated_modules') }}" method="POST" id="modulesForm">
        @csrf

        <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin am-head">
            <div class="d-flex align-items-center flex-wrap gap-3">
                <h4 class="mb-0">Active Modules</h4>
                <span class="am-count"><i data-feather="check-circle" class="icon-sm"></i> <span id="amOn">{{ $onCount }}</span> of {{ $total }} on</span>
            </div>
            <button type="submit" class="btn btn-primary btn-icon-text">
                <i class="btn-icon-prepend" data-feather="save"></i> Save Modules
            </button>
        </div>

        @if (session('messagesave'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                <i data-feather="check" class="icon-sm me-1"></i> {{ session('messagesave') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-body">
                <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3">
                    @foreach ($toggles as $key => $toggle)
                        <div class="col">
                            <label for="module_{{ $key }}" class="am-tile {{ $toggle['active'] ? 'is-on' : '' }}">
                                <span class="am-icon"><i data-feather="{{ $toggle['icon'] }}"></i></span>
                                <span class="am-text"><span class="am-label">{{ $toggle['label'] }}</span></span>
                                <span class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="module_{{ $key }}"
                                        name="modules[]" value="{{ $key }}" @checked($toggle['active'])>
                                </span>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="am-savebar d-flex justify-content-between align-items-center gap-3">
                    <span class="am-unsaved d-none" id="amUnsaved"><i data-feather="alert-circle" class="icon-sm"></i> You have unsaved changes</span>
                    <span class="ms-auto"></span>
                    <button type="submit" class="btn btn-primary btn-icon-text">
                        <i class="btn-icon-prepend" data-feather="save"></i> Save Modules
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('extra_scripts')
    <script>
        (function () {
            var form = document.getElementById('modulesForm');
            var inputs = Array.prototype.slice.call(form.querySelectorAll('.am-tile input'));
            var initial = inputs.map(function (i) { return i.checked; });

            function refresh() {
                inputs.forEach(function (input) {
                    var tile = input.closest('.am-tile');
                    tile.classList.toggle('is-on', input.checked);
                });
                document.getElementById('amOn').textContent = form.querySelectorAll('.am-tile input:checked').length;
                var changed = inputs.some(function (input, i) { return input.checked !== initial[i]; });
                document.getElementById('amUnsaved').classList.toggle('d-none', !changed);
            }

            inputs.forEach(function (input) { input.addEventListener('change', refresh); });
        })();
    </script>
@endsection
