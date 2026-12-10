@extends('backend.layouts_backend.master2')

@section('title')
    Administration
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin mb-3">
        <div>
            <h4 class="mb-1">Administration</h4>
        </div>
    </div>

    <div class="row">
        @if ((
            Auth::user()->can('staff-position-create') || Auth::user()->can('staff-position-list') ||
            {{-- Branches are hidden from the system for now: Auth::user()->can('branch-create') || Auth::user()->can('branch-list') || --}}
            Auth::user()->can('supplier-create') || Auth::user()->can('supplier-list') ||
            Auth::user()->can('client-create') || Auth::user()->can('client-list') ||
            Auth::user()->can('payment-method-create') || Auth::user()->hasRole('Super Admin')
        ))
            <div class="col-12 mb-3">
                <div class="card">
                    <div class="card-header py-2">
                        <h6 class="mb-0"><i class="link-icon" data-feather="sliders"></i> Customization</h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="row g-2">
                            {{-- Branches are hidden from the system for now.
                            @if (Auth::user()->can('branch-list') || Auth::user()->hasRole('Super Admin'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/branches', 'label' => 'Manage Branches', 'icon' => 'git-branch'])
                            @endif
                            --}}
                            @if (Auth::user()->can('supplier-list') || Auth::user()->hasRole('Super Admin'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/suppliers', 'label' => 'Manage Suppliers', 'icon' => 'truck'])
                            @endif
                            @if (Auth::user()->can('client-list') || Auth::user()->hasRole('Super Admin'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/clients', 'label' => 'Manage Clients', 'icon' => 'users'])
                            @endif
                            @if (Auth::user()->can('staff-position-list') || Auth::user()->hasRole('Super Admin'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => route('staff_positions.index'), 'label' => 'Manage Staff Positions', 'icon' => 'briefcase'])
                            @endif
                            @if (Auth::user()->can('payment-method-create') || Auth::user()->hasRole('Super Admin'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => route('payment_methods.index'), 'label' => 'Manage Payment Methods', 'icon' => 'credit-card'])
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (is_module_active(3) && (
            Auth::user()->can('role-create') || Auth::user()->can('role-list') ||
            Auth::user()->can('user-create') || Auth::user()->can('user-list') ||
            Auth::user()->can('activity_log-list') ||
            Auth::user()->hasRole('Admin') || Auth::user()->hasRole('Super Admin')
        ))
            <div class="col-12 mb-3">
                <div class="card">
                    <div class="card-header py-2">
                        <h6 class="mb-0"><i class="link-icon" data-feather="shield"></i> Access Control</h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="row g-2">
                            @if (Auth::user()->can('role-create') || Auth::user()->hasRole('Admin') || Auth::user()->hasRole('Super Admin'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/roles/create', 'label' => 'Add Role', 'icon' => 'plus'])
                            @endif
                            @if (Auth::user()->can('role-list') || Auth::user()->hasRole('Admin') || Auth::user()->hasRole('Super Admin'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/roles', 'label' => 'Manage Roles & Access', 'icon' => 'key'])
                            @endif
                            @if (Auth::user()->can('user-create') || Auth::user()->hasRole('Admin') || Auth::user()->hasRole('Super Admin'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/users/create', 'label' => 'Add User', 'icon' => 'user-plus'])
                            @endif
                            @if (Auth::user()->can('user-list') || Auth::user()->hasRole('Admin') || Auth::user()->hasRole('Super Admin'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/users', 'label' => 'View Users', 'icon' => 'users'])
                            @endif
                            @if (Auth::user()->can('activity_log-list') || Auth::user()->hasRole('Admin') || Auth::user()->hasRole('Super Admin'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/user-activity', 'label' => 'User Activities', 'icon' => 'activity'])
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (is_module_active(6) && (
            Auth::user()->can('district-create') || Auth::user()->can('district-list') ||
            Auth::user()->can('county-create') || Auth::user()->can('county-list') ||
            Auth::user()->can('sub-county-create') || Auth::user()->can('sub-county-list') ||
            Auth::user()->can('parish-create') || Auth::user()->can('parish-list')
        ))
            <div class="col-12 mb-3">
                <div class="card">
                    <div class="card-header py-2">
                        <h6 class="mb-0"><i class="link-icon" data-feather="map-pin"></i> Residences</h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="row g-2">
                            @if (Auth::user()->can('district-create'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/districts/create', 'label' => 'Add District', 'icon' => 'plus'])
                            @endif
                            @if (Auth::user()->can('district-list'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/districts', 'label' => 'View Districts', 'icon' => 'list'])
                            @endif
                            @if (Auth::user()->can('county-create'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/counties/create', 'label' => 'Add County', 'icon' => 'plus'])
                            @endif
                            @if (Auth::user()->can('county-list'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/counties', 'label' => 'View Counties', 'icon' => 'list'])
                            @endif
                            @if (Auth::user()->can('sub-county-create'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/sub_counties/create', 'label' => 'Add Subcounty', 'icon' => 'plus'])
                            @endif
                            @if (Auth::user()->can('sub-county-list'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/sub_counties', 'label' => 'View Subcounties', 'icon' => 'list'])
                            @endif
                            @if (Auth::user()->can('parish-create'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/parishes/create', 'label' => 'Add Parish', 'icon' => 'plus'])
                            @endif
                            @if (Auth::user()->can('parish-list'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => '/admin/parishes', 'label' => 'View Parishes', 'icon' => 'list'])
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @php
            $canEditCompany = is_module_active(config('website_modules.modules.website_settings.id'))
                && Auth::user()->can('website-setting-list');
        @endphp
        @if (is_module_active(7) && (
            Auth::user()->can('general-settings') || $canEditCompany
            || Auth::user()->hasRole('Admin') || Auth::user()->hasRole('Super Admin')
        ))
            <div class="col-12 mb-3">
                <div class="card">
                    <div class="card-header py-2">
                        <h6 class="mb-0"><i class="link-icon" data-feather="settings"></i> Settings</h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="row g-2">
                            @if (Auth::user()->can('general-settings') || Auth::user()->hasRole('Admin') || Auth::user()->hasRole('Super Admin'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => route('general_settings.create'), 'label' => 'General Settings', 'icon' => 'settings'])
                            @endif
                            @if ($canEditCompany)
                                @include('backend.pages_backend.menu.partials.link', ['href' => route('cms.website_settings.edit'), 'label' => 'Company Information', 'icon' => 'info'])
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (Auth::user()->hasRole('Admin') || Auth::user()->hasRole('Super Admin') || Auth::user()->can('activate-modules'))
            <div class="col-12 mb-3">
                <div class="card">
                    <div class="card-header py-2">
                        <h6 class="mb-0"><i class="link-icon" data-feather="shield"></i> Administration</h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="row g-2">
                            @if (Auth::user()->hasRole('Admin') || Auth::user()->hasRole('Super Admin') || Auth::user()->can('activate-modules'))
                                @include('backend.pages_backend.menu.partials.link', ['href' => route('settings.activate_modules'), 'label' => 'Activate Modules', 'icon' => 'toggle-right'])
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@section('extra_styles')
<style>
    .hover-shadow { transition: all 0.2s ease; cursor: pointer; }
    .hover-shadow:hover { box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1) !important; transform: translateY(-1px); }
    .card-header h6 { display: flex; align-items: center; gap: 0.5rem; font-weight: 600; }
</style>
@endsection

@section('extra_scripts')
<script>if (typeof feather !== 'undefined') { feather.replace(); }</script>
@endsection
