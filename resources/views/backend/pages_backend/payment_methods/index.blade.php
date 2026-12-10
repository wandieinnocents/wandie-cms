@extends('backend.layouts_backend.master2')

@section('title')
    All Payment Methods
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> All Payment Methods</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            @if (Auth::user()->can('payment-method-create'))
                <a href="{{ route('payment_methods.create') }}"><button type="button"
                        class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Add Payment Method
                    </button>
                </a>
            @endif

            @if (Auth::user()->can('payment-method-list'))
                <a href="{{ route('payment_methods.index') }}"><button type="button"
                        class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        View Payment Methods
                    </button>
                </a>
            @endif

        </div>
    </div>

    {{-- end header --}}

    <div class="justify-content-center">
        {{-- alert add item --}}
        @if (session('messagesave'))
            {{-- <div class="alert alert-success" > {{ session('message')}} </div> --}}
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
            {{-- <div class="alert alert-danger" > {{ session('messagedelete')}} </div> --}}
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
                                <th>Slug</th>
                                <th>Status</th>
                                <th>Created By</th>
                                <th>Updated By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payment_methods as $key => $payment_method)
                                <tr>
                                    <td>{{ $key + 1 ?? '' }}</td>
                                    <td>{{ $payment_method->name ?? '' }}</td>
                                    <td><code>{{ $payment_method->slug }}</code></td>
                                    <td>
                                        @if ($payment_method->status == 1)
                                            <span
                                                class="badge bg-success">{{ get_status_message($payment_method->status) ?? '' }}
                                            </span>
                                        @elseif($payment_method->status == 2)
                                            <span
                                                class="badge bg-danger">{{ get_status_message($payment_method->status) ?? '' }}</span>
                                        @else
                                            <span class="badge bg-warning">No Status</span>
                                        @endif
                                    </td>
                                    <td>{{ $users[$payment_method->created_by] ?? '' }}</td>
                                    <td>{{ $users[$payment_method->updated_by] ?? '' }}</td>

                                    <td>
                                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                                            @if (Auth::user()->can('payment-method-edit'))
                                                <a href="{{ route('payment_methods.edit', $payment_method->id) }}">
                                                    <button type="button"
                                                        class="btn btn-primary btn-icon me-2 mb-2 mb-md-0">
                                                        <i class="btn-icon-prepend" data-feather="edit"></i>
                                                    </button>
                                                </a>
                                            @endif

                                            @if (Auth::user()->can('payment-method-delete'))
                                                <form action="{{ route('payment_methods.destroy', $payment_method->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <a>
                                                        <button type="submit"
                                                            class="btn btn-danger btn-icon me-2 mb-2 mb-md-0">
                                                            <i class="btn-icon-prepend" data-feather="trash-2"></i>

                                                        </button> </a>
                                                </form>
                                            @endif

                                        </div>

                                        <br>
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
