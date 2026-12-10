@php
    $forModal = $forModal ?? false;
    // Pages that loop @foreach($clients as $client) leak $client into this include.
    $client = $forModal ? null : ($client ?? null);
    $errors = $errors ?? new \Illuminate\Support\MessageBag();
    $fieldValue = function (string $field, $default = '') use ($client, $forModal) {
        if ($client) {
            return $client->{$field} ?? $default;
        }
        return $forModal ? $default : old($field, $default);
    };
    $defaultClientStatus = 1;
    $clientType = $fieldValue('client_type', \App\Models\Client::TYPE_INDIVIDUAL);
    // Most clients are local (Uganda), so pre-select it rather than making every
    // create form start on a blank Country - still overridden by an existing
    // client's real value on edit, or by whatever the user picks/resubmits.
    $defaultCountryId = collect($countries ?? [])->firstWhere('country_name', 'Uganda')->id ?? '';
@endphp

<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label class="form-label required">Customer Type</label>
            <div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input client-type-input" type="radio" name="client_type"
                        id="client_type_individual" value="{{ \App\Models\Client::TYPE_INDIVIDUAL }}"
                        @checked($clientType !== \App\Models\Client::TYPE_ORGANIZATION)>
                    <label class="form-check-label" for="client_type_individual">Individual</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input client-type-input" type="radio" name="client_type"
                        id="client_type_organization" value="{{ \App\Models\Client::TYPE_ORGANIZATION }}"
                        @checked($clientType === \App\Models\Client::TYPE_ORGANIZATION)>
                    <label class="form-check-label" for="client_type_organization">Organization</label>
                </div>
            </div>

            @if ($errors->has('client_type'))
                <div class="alert alert-danger" role="alert">{{ $errors->first('client_type') }}</div>
            @endif
        </div><br>
    </div>
</div>

{{--
    One continuous flex row for every toggle-able field. Bootstrap's .row is
    flex + wrap, so hiding a .col-* with d-none removes it from the flow and
    the remaining visible fields reflow to fill the gap — no dead space, no
    per-type field grouped into separate <div class="row"> blocks that would
    each keep reserving their own line even when empty.
--}}
<div class="row client-dynamic-fields">
    <div class="col-md-4 individual-only">
        <div class="form-group">
            <label for="" class="form-label required"> Client First Name</label>
            <input type="text" name="first_name" placeholder="Enter first name" class="form-control"
                value="{{ $fieldValue('first_name') }}">

        </div><br>

        @if ($errors->has('first_name'))
            <div class="alert alert-danger" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="feather feather-alert-circle">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                {{ $errors->first('first_name') }}
            </div>
        @endif

    </div>

    <div class="col-md-4 individual-only">
        <div class="form-group">
            <label for="" class="form-label"> Last Name</label>
            <input type="text" name="last_name" placeholder="Enter last name" class="form-control"
                value="{{ $fieldValue('last_name') }}">

        </div><br>

        @if ($errors->has('last_name'))
            <div class="alert alert-danger" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="feather feather-alert-circle">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                {{ $errors->first('last_name') }}
            </div>
        @endif

    </div>

    <div class="col-md-4 individual-only">
        <div class="form-group">
            <label for="" class="form-label"> Other Names</label>
            <input type="text" name="other_names" placeholder="Enter other names" class="form-control"
                value="{{ $fieldValue('other_names') }}">

        </div><br>

        @if ($errors->has('other_names'))
            <div class="alert alert-danger" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="feather feather-alert-circle">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                {{ $errors->first('other_names') }}
            </div>
        @endif

    </div>

    <div class="col-md-4 individual-only">
        <div class="form-group">
            <label for="" class="form-label"> Age</label>
            <input type="number" name="age" placeholder="Enter age" class="form-control"
                value="{{ $fieldValue('age') }}">

        </div><br>

        @if ($errors->has('age'))
            <div class="alert alert-danger" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="feather feather-alert-circle">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                {{ $errors->first('age') }}
            </div>
        @endif

    </div>

    <div class="col-md-4 individual-only">
        <div class="form-group">
            <label for="" class="form-label">Profession </label>
            <input type="text" name="profession" placeholder="Enter profession" class="form-control"
                value="{{ $fieldValue('profession') }}">

        </div><br>

        @if ($errors->has('profession'))
            <div class="alert alert-danger" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="feather feather-alert-circle">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                {{ $errors->first('profession') }}
            </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label for="" class="form-label organization-label required-organization">Organization </label>
            <input type="text" name="organization" id="client_organization_input"
                placeholder="Enter organization" class="form-control"
                value="{{ $fieldValue('organization') }}">

        </div><br>

        @if ($errors->has('organization'))
            <div class="alert alert-danger" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="feather feather-alert-circle">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                {{ $errors->first('organization') }}
            </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label for="" class="form-label">Email </label>
            <input type="email" name="email" placeholder="Enter email" class="form-control"
                value="{{ $fieldValue('email') }}">

        </div><br>

        @if ($errors->has('email'))
            <div class="alert alert-danger" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="feather feather-alert-circle">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                {{ $errors->first('email') }}
            </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label for="" class="form-label {{ is_client_phone_required() ? 'required' : '' }}">Phone
            </label>
            <input type="text" name="phone" placeholder="Enter phone" class="form-control"
                value="{{ $fieldValue('phone') }}"
                {{ is_client_phone_required() ? 'required' : '' }}>

        </div><br>

        @if ($errors->has('phone'))
            <div class="alert alert-danger" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="feather feather-alert-circle">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                {{ $errors->first('phone') }}
            </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label for="" class="form-label">Address </label>
            <input type="text" name="address" placeholder="Enter address" class="form-control"
                value="{{ $fieldValue('address') }}">

        </div><br>

        @if ($errors->has('address'))
            <div class="alert alert-danger" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="feather feather-alert-circle">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                {{ $errors->first('address') }}
            </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label for="" class="form-label"> Country </label>
            <select name="country_id" class="form-select select_district">
                <option value=""> -- Select --</option>
                @foreach ($countries as $country)
                    <option value="{{ $country->id }}" @selected($fieldValue('country_id', $defaultCountryId) == $country->id)>
                        {{ $country->country_name }}
                    </option>
                @endforeach
            </select>
        </div><br>

        @if ($errors->has('country_id'))
            <div class="alert alert-danger" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="feather feather-alert-circle">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                {{ $errors->first('country_id') }}
            </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label for="" class="form-label">Website </label>
            <input type="text" name="website" placeholder="Enter website" class="form-control"
                value="{{ $fieldValue('website') }}">
        </div><br>

        @if ($errors->has('website'))
            <div class="alert alert-danger" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="feather feather-alert-circle">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                {{ $errors->first('website') }}
            </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="form-group">
            <label for="" class="form-label"> Client Status </label>
            <select name="client_status" class="form-select select_district">
                <option value=""> -- Select --</option>
                <option value="1" @selected($fieldValue('client_status', $defaultClientStatus) == 1)> Active </option>
                <option value="2" @selected($fieldValue('client_status', $defaultClientStatus) == 2)> In Active </option>
            </select>

        </div><br>
    </div>

    <div class="col-md-4 organization-only">
        <div class="form-group">
            <label for="" class="form-label">TIN </label>
            <input type="text" name="tin" placeholder="Enter TIN" class="form-control"
                value="{{ $fieldValue('tin') }}">
        </div><br>

        @if ($errors->has('tin'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('tin') }}</div>
        @endif
    </div>

    <div class="col-md-4 organization-only">
        <div class="form-group">
            <label for="" class="form-label">Business Registration Number </label>
            <input type="text" name="business_registration_number" placeholder="Enter registration number"
                class="form-control" value="{{ $fieldValue('business_registration_number') }}">
        </div><br>

        @if ($errors->has('business_registration_number'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('business_registration_number') }}</div>
        @endif
    </div>
</div>



{{-- image — a personal photo doesn't apply to an Organization customer --}}

<div class="form-group individual-only">
    <label for="" class="form-label"> Client Image </label>
    <input type="file" name="client_photo" id="">

    @if ($client && $client->client_photo)
        {{-- existing featured photo --}}
        <a href="javascript::void(0)">
            <img onerror="if (this.src != '{{ asset('assets/backend_assets/assets/images/nodata/missing.png') }}')
                this.src = '{{ asset('assets/backend_assets/assets/images/nodata/missing.png') }}';"
                src="{{ asset($client->client_photo) }}" alt="preview"
                style=" width:20% !important; object-fit:cover; border:2px solid black; border-radius:30px;">
        </a>
    @endif

    @if ($errors->has('client_photo'))
        <div class="alert alert-danger" role="alert">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round" class="feather feather-alert-circle">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            {{ $errors->first('client_photo') }}
        </div>
    @endif

</div><br>



{{--   brand address --}}
<div class="col-md-12">
    <div class="mb-3">
        <label class="form-label" for="validationCustom01">Description</label>

        <textarea class="form-control" name="description" placeholder="Enter client description" rows="3">{{ $fieldValue('description') }}</textarea>
        <div>

        </div>
    </div>

</div>

<script>
(function () {
    var form = document.currentScript.closest('form');
    if (!form) return;

    var typeInputs = form.querySelectorAll('.client-type-input');
    var organizationOnlyFields = form.querySelectorAll('.organization-only');
    var individualOnlyFields = form.querySelectorAll('.individual-only');
    var organizationRequired = form.querySelectorAll('.required-organization');

    function applyClientType(type) {
        var isOrganization = type === 'organization';

        // A single flex row holds every toggle-able field, so hiding one
        // with d-none lets the rest reflow to fill the space — Organization
        // only ever sees its own business fields, never a half-empty row of
        // leftover Individual fields.
        organizationOnlyFields.forEach(function (field) {
            field.classList.toggle('d-none', !isOrganization);
        });
        individualOnlyFields.forEach(function (field) {
            field.classList.toggle('d-none', isOrganization);
        });
        organizationRequired.forEach(function (el) {
            el.classList.toggle('required', isOrganization);
        });
    }

    typeInputs.forEach(function (input) {
        input.addEventListener('change', function () {
            if (input.checked) applyClientType(input.value);
        });
    });

    var checked = form.querySelector('.client-type-input:checked');
    applyClientType(checked ? checked.value : 'individual');
})();
</script>
