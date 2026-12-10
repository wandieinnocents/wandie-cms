@extends('backend.layouts_backend.master2')

@section('title')
    All Price Types
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> All Price Types</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            @if (Auth::user()->can('price-type-create'))
                <a href="/admin/price_types/create"><button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Add Price Type
                    </button>
                </a>
            @endif

        </div>
    </div>

    {{-- end header --}}

    <div class="justify-content-center">

        {{-- alert add item --}}
        @if (session('messagesave'))
            <div class="alert alert-success alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
                <i class="mdi mdi-check-all label-icon"></i>
                {{ session('messagesave') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- alert delete item --}}
        @if (session('messagedelete'))
            <div class="alert alert-danger alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
                <i class="mdi mdi-block-helper label-icon"></i>
                {{ session('messagedelete') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- alert update item --}}
        @if (session('messageupdate'))
            <div class="alert alert-info alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
                <i class="mdi mdi-check-all label-icon"></i>
                {{ session('messageupdate') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="dataTableExample" class="table">
                        <thead>
                            <tr>
                                <th>#Id</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Registered On</th>
                                <th>Use Status</th>
                                <th>Created By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($price_types as $key => $price_type)
                                <tr>
                                    <td>{{ $key + 1 ?? 'N/A' }}</td>
                                    <td>{{ $price_type->name ?? 'N/A' }}</td>
                                    <td>
                                        @if ($price_type->status == 1)
                                            <span class="badge bg-success">{{ get_status_message($price_type->status) ?? '' }}</span>
                                        @elseif($price_type->status == 2)
                                            <span class="badge bg-danger">{{ get_status_message($price_type->status) ?? '' }}</span>
                                        @else
                                            <span class="badge bg-warning">No Status</span>
                                        @endif
                                    </td>
                                    <td>{{ short_date($price_type->created_at) ?? 'N/A' }}</td>
                                    <td>
                                        @php
                                            $priceTypeInUse = $price_type->products_prices()->exists();
                                        @endphp
                                        @if ($priceTypeInUse)
                                            <span class="badge bg-success">In Use</span>
                                        @else
                                            <span class="badge bg-danger">Not In Use</span>
                                        @endif
                                    </td>
                                    <td>{{ get_user_fullname_temporary($price_type->created_by) ?? 'N/A' }}</td>
                                    <td>
                                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                                            @if (Auth::user()->can('price-type-edit'))
                                                <a href="{{ route('price_types.edit', $price_type->id) }}">
                                                    <button type="button" class="btn btn-primary btn-icon me-2 mb-2 mb-md-0">
                                                        <i class="btn-icon-prepend" data-feather="edit"></i>
                                                    </button>
                                                </a>
                                            @endif

                                            @if (Auth::user()->can('price-type-delete'))
                                                @if (!$priceTypeInUse)
                                                    <form action="{{ route('price_types.destroy', $price_type->id) }}" method="post" class="delete-prompt-form">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-icon me-2 mb-2 mb-md-0 delete-prompt-btn-class">
                                                            <i class="btn-icon-prepend" data-feather="trash-2"></i>
                                                        </button>
                                                    </form>
                                                @else
                                                    @include('backend.includes_backend.delete_in_use', ['usedBy' => 'product prices'])
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
