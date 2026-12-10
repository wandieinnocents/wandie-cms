@extends('backend.layouts_backend.master2')

@section('title')
    Edit Sub Category
@endsection

@section('content')
    @include('backend.pages_backend.product_sub_categories.includes.form_page', ['title' => 'Edit Sub Category', 'action' => route('product_sub_categories.update', $product_sub_category->id), 'method' => 'PUT'])
@endsection

@section('extra_scripts')
    <script>
        $('.select_district').select2({ width: '100%' });
    </script>
@endsection
