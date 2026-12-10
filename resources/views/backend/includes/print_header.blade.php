@php
    // Organisation details from Website Settings; pages may still pass their own $company_info.
    $company_info = $company_info ?? company_profile();
    $companyDetails = array_filter([
        $company_info->company_address ? 'Address: '.$company_info->company_address : null,
        $company_info->company_phones ? 'Contacts: '.$company_info->company_phones : null,
        $company_info->company_email ? 'Email: '.$company_info->company_email : null,
        $company_info->company_website_url ? 'Website: '.$company_info->company_website_url : null,
    ]);
@endphp
<div class="print-header">
    @if ($company_info->company_logo)
        <img class="company-logo" src="{{ $company_info->company_logo }}" alt="Company Logo">
    @endif
    <div class="company-info">
        @if ($companyDetails)
            <p class="company-details">{{ implode(' | ', $companyDetails) }}</p>
        @endif
    </div>
</div>
