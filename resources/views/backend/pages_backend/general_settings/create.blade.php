@extends('backend.layouts_backend.master2')

@section('title')
    General Settings
@endsection

@section('extra_styles')
    <style>
        .tab-content-vertical {
            max-height: 400px;
            overflow-y: auto;
        }

        .nav-tabs-vertical {
            max-height: 400px;
            overflow-y: auto;
            display: block;
        }

        .row .col {
            margin-top: 10px;
        }
    </style>
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> General Settings</h4>
        </div>

    </div>
    <hr>

    {{-- end header --}}

    <div class="row">



        <div class="col-md-12">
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
                <div class="alert alert-danger alert-dismissible alert-label-icon label-arrow fade show mb-3"
                    role="alert">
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

            <div class="card" style="margin-top:60px;">

                <div class="card-body" style="padding-top:60px;padding-bottom:60px;">

                    <form action="{{ route('general_settings.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <!-- Navigation Tabs -->
                            <div class="col-12 col-md-3 pe-0 ps-0">
                                <div class="nav nav-tabs nav-tabs-vertical" id="v-tab" role="tablist"
                                    aria-orientation="vertical">
                                    <a class="nav-link active" id="product_tab" data-bs-toggle="pill" href="#product_header_tab"
                                        role="tab" aria-controls="product_header_tab" aria-selected="true">Product/Service
                                        Settings </a>
                                    <a class="nav-link" id="client_settings_tab_nav" data-bs-toggle="pill" href="#client_settings_tab"
                                        role="tab" aria-controls="client_settings_tab" aria-selected="false">Client
                                        Settings </a>
                                    <a class="nav-link" id="bank_information_tab_nav" data-bs-toggle="pill" href="#bank_information_tab"
                                        role="tab" aria-controls="bank_information_tab" aria-selected="false">Bank
                                        Information </a>
                                    <a class="nav-link" id="payment_providers_tab_nav" data-bs-toggle="pill" href="#payment_providers_tab"
                                        role="tab" aria-controls="payment_providers_tab" aria-selected="false">Payment Service
                                        Providers </a>
                                    @can('project-manage-settings')
                                    <a class="nav-link" id="project_settings_tab_nav" data-bs-toggle="pill" href="#project_settings_tab"
                                        role="tab" aria-controls="project_settings_tab" aria-selected="false">Project
                                        Settings </a>
                                    @endcan
                                    {{-- <a class="nav-link" id="v-messages-tab" data-bs-toggle="pill" href="#v-messages"
                                        role="tab" aria-controls="v-messages" aria-selected="false">Messages</a>
                                    <a class="nav-link" id="v-settings-tab" data-bs-toggle="pill" href="#v-settings"
                                        role="tab" aria-controls="v-settings" aria-selected="false">Settings</a> --}}


                                </div> <br>

                                {{-- save button --}}
                                <div class="row">
                                    <div class="col-12 col-md text-center text-md-start">
                                        <button type="submit" class="btn btn-primary w-100" name="submit_btn"
                                            value="complete"><i class="btn-icon-prepend" data-feather="plus-circle"></i>
                                            Update
                                        </button>

                                    </div>
                                </div> <br>
                                {{-- end of save button --}}
                            </div>

                            <!-- Tab Content  -->
                            <div class="col-12 col-md-9 ps-0">
                                <div class="tab-content tab-content-vertical border p-3" id="v-tabContent">
                                    {{-- product settings --}}
                                    <div class="tab-pane fade show active" id="product_header_tab" role="tabpanel"
                                        aria-labelledby="analytics_tab">
                                        <div class="tab-pane fade show active" id="product_settings" role="tabpanel"
                                            aria-labelledby="product_settings_tab">

                                            <div class="row"
                                                style="background-color:#071d3e; color:#ffffff; padding:15px; margin:0px;">
                                                Enable or disabled Fields when adding a new product or service
                                            </div> <br>
                                            <hr>

                                            <p>The "Enable or disabled Fields when adding a new product or service " feature allows the
                                                business administrator to control whether certain fields are important to
                                                the business or they can register an item without them</p>
                                            <hr>

                                            {{-- Product variants are switched off for now (not required in this project).
                                            <div class="row"
                                                style="background-color:#071d3e; color:#ffffff; padding:15px; margin:0px;">
                                                Product Variants (Size &amp; Colour)
                                            </div> <br>

                                            <p>When enabled, the Variants section shows on the product form so an item can be stocked
                                                and priced per size and colour. When disabled, the section is hidden (products that already
                                                have variants still show theirs, so nothing is lost).</p>

                                            <div class="mb-4">
                                                <input type="hidden" name="product_variants" value="0">
                                                <div class="form-check form-switch">
                                                    <input type="checkbox" class="form-check-input" value="1" name="product_variants" id="product_variants"
                                                        @checked(($product_variants_value ?? 2) == 2)>
                                                    <label class="form-check-label" for="product_variants">Enable product variants</label>
                                                </div>
                                            </div>
                                            <hr>
                                            --}}

                                            <div class="row row-cols-1 row-cols-md-4 mt-5">
                                                <div class="col">
                                                    <div class="form-check">
                                                        <input name="product_create_form_fields[]"
                                                            class="form-check-input" type="checkbox" value="1"
                                                            id="product_expiry_date"
                                                            @if (is_array($product_create_form_fields_values)) @if (in_array(1, $product_create_form_fields_values ?? '')) checked @endif
                                                            @endif

                                                        > &nbsp;
                                                        <label class="form-check-label" for="product_expiry_date"
                                                            style="margin-top:3px;">
                                                            Expiry Date
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col ">
                                                    <div class="form-check">
                                                        <input name="product_create_form_fields[]"
                                                            class="form-check-input" type="checkbox" value="2"
                                                            id="product_stock_quantity"
                                                            @if (is_array($product_create_form_fields_values)) @if (in_array(2, $product_create_form_fields_values ?? '')) checked @endif
                                                            @endif
                                                            
                                                            > &nbsp;
                                                        <label class="form-check-label" for="product_stock_quantity"
                                                            style="margin-top:3px;">
                                                            Stock Quantity
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col ">
                                                    <div class="form-check">
                                                        <input name="product_create_form_fields[]"
                                                            class="form-check-input " type="checkbox" value="3"
                                                            id="cost_price"
                                                            @if (is_array($product_create_form_fields_values)) @if (in_array(3, $product_create_form_fields_values ?? '')) checked @endif
                                                            @endif
                                                            
                                                            >
                                                        &nbsp;
                                                        <label class="form-check-label" for="cost_price"
                                                            style="margin-top:3px;">
                                                            Cost Price
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col ">
                                                    <div class="form-check">
                                                        <input name="product_create_form_fields[]"
                                                            class="form-check-input " type="checkbox" value="4"
                                                            id="featured_image"
                                                            @if (is_array($product_create_form_fields_values)) @if (in_array(4, $product_create_form_fields_values ?? '')) checked @endif
                                                            @endif
                                                            
                                                            >
                                                        &nbsp;
                                                        <label class="form-check-label" for="featured_image"
                                                            style="margin-top:3px;">
                                                            Featured Image
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col ">
                                                    <div class="form-check">
                                                        <input name="product_create_form_fields[]"
                                                            class="form-check-input " type="checkbox" value="5"
                                                            id="product_gallery"
                                                            @if (is_array($product_create_form_fields_values)) @if (in_array(5, $product_create_form_fields_values ?? '')) checked @endif
                                                            @endif
                                                            
                                                            >
                                                        &nbsp;
                                                        <label class="form-check-label" for="product_gallery"
                                                            style="margin-top:3px;">
                                                            Gallery
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col ">
                                                    <div class="form-check">
                                                        <input name="product_create_form_fields[]"
                                                            class="form-check-input " type="checkbox" value="6"
                                                            id="stock_alert"
                                                            @if (is_array($product_create_form_fields_values)) @if (in_array(6, $product_create_form_fields_values ?? '')) checked @endif
                                                            @endif
                                                            
                                                            >
                                                        &nbsp;
                                                        <label class="form-check-label" for="stock_alert"
                                                            style="margin-top:3px;">
                                                            Stock Alert
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col ">
                                                    <div class="form-check">
                                                        <input name="product_create_form_fields[]"
                                                            class="form-check-input " type="checkbox" value="7"
                                                            id="product_description"
                                                            @if (is_array($product_create_form_fields_values)) @if (in_array(7, $product_create_form_fields_values ?? '')) checked @endif
                                                            @endif
                                                            
                                                            >
                                                        &nbsp;
                                                        <label class="form-check-label" for="product_description"
                                                            style="margin-top:3px;">
                                                            Description
                                                        </label>
                                                    </div>
                                                </div>



                                            </div>

                                        </div>
                                    </div>
                                    {{-- end of product settings --}}

                                    {{-- client settings --}}
                                    <div class="tab-pane fade" id="client_settings_tab" role="tabpanel"
                                        aria-labelledby="client_settings_tab_nav">
                                        <div class="row"
                                            style="background-color:#071d3e; color:#ffffff; padding:15px; margin:0px;">
                                            Make phone number compulsory when creating/editing clients
                                        </div> <br>
                                        <hr>

                                        <p>The "Make phone number compulsory when creating/editing clients" feature allows the
                                            business administrator to control whether the phone number field is required when
                                            adding or editing clients. When enabled, users must provide a phone number. When
                                            disabled, the phone number is optional.</p>
                                        <hr>

                                        <div class="mb-4">
                                            <div class="form-check mb-2">
                                                <input type="radio" class="form-check-input" value="1"
                                                    name="client_phone_required" id="client_phone_required_disabled" checked
                                                    @checked(($client_phone_required_value ?: 1) == 1)>
                                                <label class="form-check-label" for="client_phone_required_disabled">
                                                    Disable (Phone optional)
                                                </label>
                                            </div>
                                            <div class="form-check mb-2">
                                                <input type="radio" class="form-check-input" value="2"
                                                    name="client_phone_required" id="client_phone_required_enabled"
                                                    @checked(($client_phone_required_value ?: 1) == 2)>
                                                <label class="form-check-label" for="client_phone_required_enabled">
                                                    Enable (Phone compulsory)
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- end of client settings --}}

                                    {{-- bank information --}}
                                    @php
                                        $bankFields = \App\Models\GeneralSetting::BANK_ACCOUNT_FIELDS;
                                        $bankRows = old('bank_accounts', $bank_accounts ?? []);
                                        $bankRows = $bankRows ?: [array_fill_keys(array_keys($bankFields), '')];
                                    @endphp
                                    <div class="tab-pane fade" id="bank_information_tab" role="tabpanel" aria-labelledby="bank_information_tab_nav">
                                        <div class="row" style="background-color:#071d3e; color:#ffffff; padding:15px; margin:0px;">Bank Information</div><br>
                                        <p>The bank accounts customers pay into when they choose <strong>Bank Transfer</strong> at checkout. They are shown on the checkout and order confirmation pages. A row without a bank name and account number is ignored.</p>
                                        @if ($errors->has('bank_accounts') || $errors->has('bank_accounts.*'))
                                            <div class="alert alert-danger">{{ collect($errors->get('bank_accounts.*'))->flatten()->first() ?? $errors->first('bank_accounts') }}</div>
                                        @endif
                                        <div id="bankAccountRows">
                                            @foreach (array_values($bankRows) as $i => $row)
                                                <div class="border rounded p-3 mb-3 bank-account-row">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <strong>Bank Account <span class="bank-account-number">{{ $i + 1 }}</span></strong>
                                                        <button type="button" class="btn btn-sm btn-outline-danger remove-bank-account"><i data-feather="trash-2" style="width:14px;height:14px"></i> Remove</button>
                                                    </div>
                                                    <div class="row g-3">
                                                        @foreach ($bankFields as $field => $label)
                                                            <div class="col-md-6">
                                                                <label class="form-label">{{ $label }}</label>
                                                                <input type="text" class="form-control" data-field="{{ $field }}" name="bank_accounts[{{ $i }}][{{ $field }}]" value="{{ $row[$field] ?? '' }}">
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <button type="button" class="btn btn-outline-primary btn-sm" id="addBankAccount"><i data-feather="plus" style="width:14px;height:14px"></i> Add Bank Account</button>
                                    </div>
                                    {{-- end of bank information --}}

                                    {{-- payment service providers (config/payment_gateways.php) --}}
                                    <div class="tab-pane fade" id="payment_providers_tab" role="tabpanel" aria-labelledby="payment_providers_tab_nav">
                                        <h5 class="mb-2">Payment Service Providers</h5>
                                        <p>Online payment providers. Enter the keys from your provider account and tick <strong>Enabled</strong>; the provider then shows at checkout as long as its Payment Method (Administration &gt; Payment Methods, same slug) is active. Saved secrets are stored encrypted and not shown again: leave them blank to keep them.</p>
                                        @if ($errors->has('payment_providers.*'))
                                            <div class="alert alert-danger">{{ collect($errors->get('payment_providers.*'))->flatten()->first() }}</div>
                                        @endif
                                        @forelse ($payment_gateways as $slug => $gateway)
                                            @php
                                                $saved = $payment_credentials[$slug] ?? [];
                                                $old = old('payment_providers.'.$slug, []);
                                            @endphp
                                            <div class="border rounded p-3 mb-3">
                                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                                    <strong>{{ $gateway->name() }} <code class="ms-1">{{ $slug }}</code></strong>
                                                    <span>
                                                        @if ($gateway->isConfigured())
                                                            <span class="badge bg-success">Configured</span>
                                                        @else
                                                            <span class="badge bg-secondary">Not configured</span>
                                                        @endif
                                                        @if (! $payment_method_slugs->contains($slug))
                                                            <span class="badge bg-warning text-dark">No active Payment Method "{{ $slug }}"</span>
                                                        @endif
                                                    </span>
                                                </div>
                                                <div class="form-check form-switch mb-3">
                                                    <input type="hidden" name="payment_providers[{{ $slug }}][enabled]" value="0">
                                                    <input class="form-check-input" type="checkbox" id="provider_{{ $slug }}_enabled" name="payment_providers[{{ $slug }}][enabled]" value="1" @checked($old ? ! empty($old['enabled']) : ! empty($saved['enabled']))>
                                                    <label class="form-check-label" for="provider_{{ $slug }}_enabled">Enabled: offer {{ $gateway->name() }} at checkout</label>
                                                </div>
                                                <div class="row">
                                                    @foreach ($gateway->fields() as $key => $field)
                                                        @php $type = $field['type'] ?? 'text'; @endphp
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label" for="provider_{{ $slug }}_{{ $key }}">{{ $field['label'] }}</label>
                                                            @if ($type === 'select')
                                                                <select class="form-select" id="provider_{{ $slug }}_{{ $key }}" name="payment_providers[{{ $slug }}][{{ $key }}]">
                                                                    @foreach ($field['options'] as $value => $label)
                                                                        <option value="{{ $value }}" @selected(($old[$key] ?? $saved[$key] ?? array_key_first($field['options'])) === $value)>{{ $label }}</option>
                                                                    @endforeach
                                                                </select>
                                                            @elseif ($type === 'secret')
                                                                <input type="password" class="form-control" id="provider_{{ $slug }}_{{ $key }}" name="payment_providers[{{ $slug }}][{{ $key }}]" autocomplete="new-password"
                                                                    placeholder="{{ ! empty($saved[$key]) ? 'Saved. Leave blank to keep it' : 'Enter '.strtolower($field['label']) }}">
                                                            @else
                                                                <input type="text" class="form-control" id="provider_{{ $slug }}_{{ $key }}" name="payment_providers[{{ $slug }}][{{ $key }}]" value="{{ $old[$key] ?? $saved[$key] ?? '' }}" placeholder="{{ $field['placeholder'] ?? '' }}" autocomplete="off">
                                                            @endif
                                                            @if (! empty($field['help']))
                                                                <small class="text-muted">{{ $field['help'] }}</small>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <div class="small text-muted">
                                                    Notification (IPN) URL: <code>{{ ! empty($saved['public_url']) ? rtrim($saved['public_url'], '/').route('payments.ipn', $slug, false) : route('payments.ipn', $slug) }}</code><br>
                                                    Return URL: <code>{{ route('payments.return', $slug) }}</code><br>
                                                    These are registered with {{ $gateway->name() }} automatically; the site must be reachable on the internet for payment notifications to arrive.
                                                </div>
                                            </div>
                                        @empty
                                            <p class="text-muted">No payment providers are set up in config/payment_gateways.php.</p>
                                        @endforelse
                                    </div>
                                    {{-- end of payment service providers --}}

                                    @can('project-manage-settings')
                                    @php $ps = $project_settings ?? []; @endphp
                                    <div class="tab-pane fade" id="project_settings_tab" role="tabpanel" aria-labelledby="project_settings_tab_nav">
                                        <div class="row" style="background-color:#071d3e; color:#ffffff; padding:15px; margin:0px;">Project Settings</div><br><hr>

                                        <div class="row" style="background-color:#071d3e; color:#ffffff; padding:10px; margin:0;">
                                            Client on Projects
                                            <span class="ms-1" style="display:inline-block;vertical-align:middle;"
                                                title="Enable this only if projects in your business are typically tied to a client (e.g. client/agency work).">
                                                <i data-feather="info" style="width:14px;height:14px"></i>
                                            </span>
                                        </div><br>
                                        <div class="mb-4">
                                            <div class="form-check mb-2">
                                                <input type="radio" class="form-check-input" value="1" name="project_client_enabled" id="project_client_enabled_disabled"
                                                    @checked((int) ($ps['project_client_enabled'] ?? 1) === 1)>
                                                <label class="form-check-label" for="project_client_enabled_disabled">Disabled</label>
                                            </div>
                                            <div class="form-check mb-2">
                                                <input type="radio" class="form-check-input" value="2" name="project_client_enabled" id="project_client_enabled_enabled"
                                                    @checked((int) ($ps['project_client_enabled'] ?? 1) === 2)>
                                                <label class="form-check-label" for="project_client_enabled_enabled">Enabled</label>
                                            </div>
                                        </div>
                                    </div>
                                    @endcan

                                </div>
                            </div>
                        </div>




                    </form>
                </div>

            </div>

        </div>

    </div>
@endsection




@section('extra_scripts')
    {{-- handline select2  --}}
    <script>
        // all select2 ids
        $('.select_district,.add_more_select_ids').select2({
            width: '100%',
        });

        // make select2 better display in input fields //avoid overlap
        $('.select2-selection.select2-selection--single').css('height', 'calc(2.85rem)');
        $('.select2-selection.select2-selection--single').css('padding-top', '3px');
        $('.select2-selection__arrow').css('top', '10px');
    </script>

    {{-- Bank Information: add and remove bank account rows --}}
    <script>
        (function () {
            var box = document.getElementById('bankAccountRows');
            if (!box) return;
            function renumber() {
                box.querySelectorAll('.bank-account-row').forEach(function (row, i) {
                    row.querySelector('.bank-account-number').textContent = i + 1;
                    row.querySelectorAll('input[data-field]').forEach(function (input) {
                        input.name = 'bank_accounts[' + i + '][' + input.dataset.field + ']';
                    });
                });
            }
            document.getElementById('addBankAccount').addEventListener('click', function () {
                var row = box.querySelector('.bank-account-row').cloneNode(true);
                row.querySelectorAll('input').forEach(function (input) { input.value = ''; });
                box.appendChild(row);
                renumber();
                row.querySelector('input').focus();
            });
            box.addEventListener('click', function (e) {
                var btn = e.target.closest('.remove-bank-account');
                if (!btn) return;
                var row = btn.closest('.bank-account-row');
                if (box.querySelectorAll('.bank-account-row').length > 1) {
                    row.remove();
                } else {
                    row.querySelectorAll('input').forEach(function (input) { input.value = ''; });
                }
                renumber();
            });
        })();
    </script>

    {{-- deep-link to a specific settings tab via URL hash, e.g. #project_settings_tab --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var hash = window.location.hash;
            if (!hash) return;

            var targetPane = document.querySelector(hash);
            if (!targetPane || !targetPane.classList.contains('tab-pane')) return;

            var navLink = document.querySelector('#v-tab a[href="' + hash + '"]');
            if (!navLink) return;

            if (typeof bootstrap !== 'undefined' && bootstrap.Tab) {
                new bootstrap.Tab(navLink).show();
            } else {
                document.querySelectorAll('#v-tab .nav-link').forEach(function (el) { el.classList.remove('active'); });
                document.querySelectorAll('#v-tabContent .tab-pane').forEach(function (el) {
                    el.classList.remove('show', 'active');
                });
                navLink.classList.add('active');
                targetPane.classList.add('show', 'active');
            }

            targetPane.scrollIntoView({ block: 'start' });
        });
    </script>
@endsection
