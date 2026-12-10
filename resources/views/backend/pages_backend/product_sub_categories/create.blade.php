@extends('backend.layouts_backend.master2')

@section('title')
    Add Sub Category
@endsection

@section('content')
    @include('backend.pages_backend.product_sub_categories.includes.form_page', ['title' => 'Add Sub Category', 'action' => route('product_sub_categories.store'), 'method' => 'POST', 'product_sub_category' => null])
@endsection

@section('extra_scripts')
    <script>
        $('.select_district').select2({ width: '100%' });
    </script>
@endsection
