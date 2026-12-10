{{-- Shared by create and edit. Pass $title, $action, $method (POST|PUT), $product_sub_category, $product_categories. --}}
<div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
    <div>
        <h4 class="mb-3 mb-md-0">{{ $title }}</h4>
        <p class="text-muted mb-0 small">Parent Category &rsaquo; Category &rsaquo; <strong>Sub Category</strong></p>
    </div>
    <div class="d-flex align-items-center flex-wrap text-nowrap">
        @can('product-sub-category-list')
            <a href="{{ route('product_sub_categories.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                <i class="btn-icon-prepend" data-feather="eye"></i> View Sub Categories
            </a>
        @endcan
        @include('backend.pages_backend.menu.partials.product_navigation')
    </div>
</div>
<hr>

<div class="row justify-content-center">
    <div class="col-lg-7 col-xl-6">
        @include('backend.pages_backend.product_sub_categories.includes.alerts')
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if ($method === 'PUT') @method('PUT') @endif

                    @include('backend.pages_backend.product_sub_categories.includes.form_fields', [
                        'product_sub_category' => $product_sub_category,
                        'product_categories' => $product_categories,
                        'selected_category_id' => $selected_category_id ?? null,
                    ])

                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <button type="submit" class="btn btn-primary btn-icon-text">
                            <i class="btn-icon-prepend" data-feather="save"></i> Save
                        </button>
                        @if ($method === 'POST')
                            <button type="submit" name="after_save" value="add_another" class="btn btn-outline-primary btn-icon-text">
                                <i class="btn-icon-prepend" data-feather="plus-circle"></i> Save &amp; add another
                            </button>
                        @endif
                        @if (! empty($selected_category_id))
                            <a href="{{ route('product_categories.index') }}" class="btn btn-light ms-auto">Done, back to categories</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
