{{-- Sub category list. Pass $product_sub_categories and $inactive (bool). --}}
<div class="table-responsive">
    <table id="dataTableExample" class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Code</th>
                <th>Image</th>
                <th>Parent Category</th>
                <th>Category</th>
                <th>Sub Category</th>
                <th>Status</th>
                <th>Products</th>
                <th>Registered On</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($product_sub_categories as $sub)
                @php $inUse = $sub->products_count > 0; @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $sub->product_sub_category_code ?? 'N/A' }}</td>
                    <td>@include('backend.pages_backend.includes._table_thumb', ['src' => $sub->product_sub_category_image, 'alt' => $sub->product_sub_category_name])</td>
                    <td>{{ $sub->product_category->parent_product_category->parent_product_category_name ?? 'N/A' }}</td>
                    <td>{{ $sub->product_category->product_category_name ?? 'N/A' }}</td>
                    <td>{{ $sub->product_sub_category_name }}</td>
                    <td>
                        @if ($sub->product_sub_category_status == 2)
                            <span class="badge bg-danger">In Active</span>
                        @else
                            <span class="badge bg-success">Active</span>
                        @endif
                    </td>
                    <td>
                        @if ($inUse)
                            <span class="badge bg-success">{{ $sub->products_count }} in use</span>
                        @else
                            <span class="badge bg-secondary">Not in use</span>
                        @endif
                    </td>
                    <td>{{ short_date($sub->created_at) ?? 'N/A' }}</td>
                    <td>
                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                            @if ($inactive)
                                @can('restore-inactive-product-sub-categories')
                                    <form action="{{ route('pscategory.restore_inactive_pscategory', $sub->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-success btn-icon me-2 mb-2 mb-md-0" title="Restore" aria-label="Restore">
                                            <i class="btn-icon-prepend" data-feather="rotate-ccw"></i>
                                        </button>
                                    </form>
                                @endcan
                                @can('product-sub-category-delete')
                                    @if (! $inUse)
                                        <form action="{{ route('pscategory.force_delete_pscategory', $sub->id) }}" method="POST" class="delete-prompt-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-icon me-2 mb-2 mb-md-0 delete-prompt-btn-class" title="Delete permanently" aria-label="Delete permanently">
                                                <i class="btn-icon-prepend" data-feather="trash-2"></i>
                                            </button>
                                        </form>
                                    @else
                                        @include('backend.includes_backend.delete_in_use', ['usedBy' => 'products'])
                                    @endif
                                @endcan
                            @else
                                @can('product-sub-category-edit')
                                    <a href="{{ route('product_sub_categories.edit', $sub->id) }}" class="btn btn-primary btn-icon me-2 mb-2 mb-md-0" title="Edit" aria-label="Edit">
                                        <i class="btn-icon-prepend" data-feather="edit"></i>
                                    </a>
                                @endcan
                                @can('product-sub-category-delete')
                                    @if (! $inUse)
                                        <form action="{{ route('product_sub_categories.destroy', $sub->id) }}" method="POST" class="delete-prompt-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-icon me-2 mb-2 mb-md-0 delete-prompt-btn-class" title="Delete" aria-label="Delete">
                                                <i class="btn-icon-prepend" data-feather="trash-2"></i>
                                            </button>
                                        </form>
                                    @else
                                        @include('backend.includes_backend.delete_in_use', ['usedBy' => 'products'])
                                    @endif
                                @endcan
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
