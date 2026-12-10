<?php

namespace App\Http\Controllers\BackEnd\GeneralSettings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Country;
use Illuminate\Support\Facades\Auth;
use App\Models\Branch;
use App\Models\GeneralSetting;
use App\Models\PermissionCategory;
use App\Models\PaymentMethod;
use App\Services\Payments\PaymentGatewayManager;
use App\Services\Modules\ModuleCatalog;


class GeneralSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(PaymentGatewayManager $gateways)
    {
        $countries = Country::orderBy('country_name', 'asc')->get();
        $branches = Branch::orderBy('branch_name', 'asc')->get();
        $company_info = company_profile();
        $general_settings_record = GeneralSetting::first();
        $decode_general_settings = !empty($general_settings_record->settings) ? json_decode($general_settings_record->settings, true) : null;
        $product_variants_value = $decode_general_settings['product_variants'] ?? 2;
        $product_create_form_fields_values = $decode_general_settings['product_create_form_fields'] ?? '';
        $client_phone_required_value = $decode_general_settings['client_phone_required'] ?? '';
        $projectSettings = get_project_settings();

        $data = [
            'countries' => $countries,
            'branches' => $branches,
            'company_info' => $company_info,
            'general_settings_record' => $general_settings_record,
            'product_variants_value' => $product_variants_value,
            'product_create_form_fields_values' => $product_create_form_fields_values,
            'client_phone_required_value' => $client_phone_required_value,
            'project_settings' => $projectSettings,
            'bank_accounts' => GeneralSetting::bankAccounts(),
            // Payment Service Providers: each provider with its saved credentials (secrets only shown as "saved").
            'payment_gateways' => $gateways->all(),
            'payment_credentials' => collect($gateways->all())->mapWithKeys(fn ($g, $slug) => [$slug => $gateways->credentials($slug)])->all(),
            'payment_method_slugs' => PaymentMethod::active()->pluck('slug'),
        ];

        return view('backend.pages_backend.general_settings.create', $data );
    }

    /** Activate Modules: one switch per main sidebar item (ModuleCatalog::menuToggles()). */
    public function activate_modules(){
        $toggles = app(ModuleCatalog::class)->menuToggles();
        $activeIds = PermissionCategory::where('is_module_active', 1)->pluck('id')->map(fn ($id) => (int) $id)->all();

        foreach ($toggles as &$toggle) {
            // On when any module behind the item is on (the item then shows in the sidebar).
            $toggle['active'] = (bool) array_intersect($toggle['ids'], $activeIds);
        }
        unset($toggle);

        return view('backend.pages_backend.general_settings.activate_modules', [
            'toggles' => collect($toggles),
        ]);
    }

    public function store_activated_modules(Request $request){
        $catalog = app(ModuleCatalog::class);
        $turnedOn = array_map('strval', (array) $request->input('modules', []));

        foreach ($catalog->menuToggles() as $key => $toggle) {
            $categories = PermissionCategory::whereIn('id', $toggle['ids'])->get();

            if (! in_array($key, $turnedOn, true)) {
                // Off: the item and everything under it.
                $categories->each->update(['is_module_active' => 0]);
            } elseif (! $categories->contains('is_module_active', 1)) {
                // Turned on from off: everything under it. (An item that was already on keeps
                // its sub-modules as they were.)
                $categories->each->update(['is_module_active' => 1]);
            }
        }
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        // Core modules stay available for Admins.
        PermissionCategory::whereIn('id', $catalog->alwaysActiveIds())
            ->update(['is_module_active' => 1]);
        PermissionCategory::whereIn('id', $catalog->superAdminOnlyIds())
            ->update(['is_module_active' => 0]);

        return redirect()->route('settings.activate_modules')->with('messagesave', 'Activated Modules Saved Successfully');

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, PaymentGatewayManager $gateways)
    {
        $request->validate([
            'payment_providers' => ['nullable', 'array'],
            'payment_providers.*' => ['array'],
            'payment_providers.*.*' => ['nullable', 'string', 'max:500'],
            'payment_providers.*.sandbox_url' => ['nullable', 'url:https'],
            'payment_providers.*.live_url' => ['nullable', 'url:https'],
            'payment_providers.*.public_url' => ['nullable', 'url:http,https'],
            'bank_accounts' => ['nullable', 'array', 'max:20'],
            'bank_accounts.*.bank_name' => ['nullable', 'string', 'max:255'],
            'bank_accounts.*.account_name' => ['nullable', 'string', 'max:255'],
            'bank_accounts.*.account_number' => ['nullable', 'string', 'max:100'],
            'bank_accounts.*.branch' => ['nullable', 'string', 'max:255'],
            'bank_accounts.*.swift_code' => ['nullable', 'string', 'max:50'],
        ], [], [
            'bank_accounts.*.bank_name' => 'bank name',
            'bank_accounts.*.account_name' => 'account name',
            'bank_accounts.*.account_number' => 'account number',
            'bank_accounts.*.branch' => 'branch',
            'bank_accounts.*.swift_code' => 'SWIFT code',
            'payment_providers.*.sandbox_url' => 'sandbox API URL',
            'payment_providers.*.live_url' => 'live API URL',
            'payment_providers.*.public_url' => 'public site URL',
        ]);

        $general_settings_record = GeneralSetting::first();
        $general_settings = [
            // 'price_type' => $request->price_type, // Price Types are not used in this project
            // Product variants are switched off for now; the setting is no longer on the form.
            // 'product_variants' => $request->boolean('product_variants') ? 2 : 1,
            'product_variants' => 1,
            "product_create_form_fields" => $request->product_create_form_fields,
            "client_phone_required" => $request->client_phone_required,
            // Bank Information: the accounts shown to customers who pay by bank transfer.
            'bank_accounts' => GeneralSetting::cleanBankAccounts($request->input('bank_accounts', [])),
        ];

        if (Auth::user()->can('project-manage-settings')) {
            $general_settings = array_merge($general_settings, [
                'project_client_enabled' => $request->project_client_enabled ?? 1,
            ]);
        }

        if ($general_settings_record) {
            // dd($general_settings_record->settings);
            $existing_setting = json_decode($general_settings_record->settings, true) ?? [];
            $updated_settings  = array_merge($existing_setting, $general_settings);

            $general_settings_record->settings = !empty($updated_settings) ? json_encode($updated_settings) : null;
            $general_settings_record->created_by     =  Auth::user()->id;
            $general_settings_record->updated_by     =  Auth::user()->id;
            $general_settings_record->save();
            
        } else {
            $settings_info = new GeneralSetting();
            $settings_info->settings = !empty($general_settings) ? json_encode($general_settings) : null;
            $settings_info->created_by     =  Auth::user()->id;
            $settings_info->updated_by     =  Auth::user()->id;
            $settings_info->save();
        }

        // Payment Service Providers: saved after the other settings (each save re-reads the record).
        foreach ($request->input('payment_providers', []) as $slug => $values) {
            if (is_array($values)) {
                $gateways->saveCredentials((string) $slug, $values);
            }
        }

        return redirect()->route('general_settings.create')->with('messagesave', 'General Settings  Saved Successfully');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
