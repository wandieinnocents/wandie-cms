<?php

namespace App\Services\Suppliers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * Single implementation of supplier creation.
 */
class SupplierService
{
    /** Validation shared by create() and update(). */
    public function validationRules(): array
    {
        return [
            'supplier_code' => 'nullable',
            'supplier_name' => 'required',
            'supplier_email' => 'nullable',
            'supplier_phone' => 'nullable',
            'supplier_address' => 'nullable',
            'supplier_city' => 'nullable',
            'supplier_country' => 'nullable',
            'supplier_organization' => 'nullable',
            'supplier_status' => 'nullable',
            'supplier_description' => 'nullable',
            'supplier_website_url' => 'nullable',
            'supplier_image' => 'nullable|mimes:jpeg,jpg,png',
        ];
    }

    /**
     * @throws ValidationException
     */
    public function create(Request $request): Supplier
    {
        $request->validate($this->validationRules());

        $supplier = new Supplier;
        $supplier->supplier_name = $request->supplier_name;
        $supplier->supplier_email = $request->supplier_email;
        $supplier->supplier_phone = $request->supplier_phone;
        $supplier->supplier_address = $request->supplier_address;
        $supplier->supplier_city = $request->supplier_city;
        $supplier->supplier_country = $request->supplier_country;
        $supplier->supplier_organization = $request->supplier_organization;
        $supplier->supplier_status = $request->supplier_status;
        $supplier->supplier_description = $request->supplier_description;
        $supplier->supplier_website_url = $request->supplier_website_url;
        $supplier->created_by = Auth::user()->id;

        if ($request->hasfile('supplier_image')) {
            $file = $request->file('supplier_image');
            $extension = $file->getClientOriginalExtension();
            $filename = time().'.'.$extension;
            // public_path() rather than the bare relative path: public_upload_path()
            // is relative to the working directory, which is public/ under the web
            // server but the project root when this runs from the console.
            $file->move(public_path(public_upload_path('supplier_images')), $filename);
            $supplier->supplier_image = public_upload_url('supplier_images', $filename);
        }

        $supplier->save();

        // The code is derived from the id, so it can only be set after saving.
        $supplier->supplier_code = 'SPL-'.$supplier->id;
        $supplier->save();

        return $supplier;
    }

    /**
     * @throws ValidationException
     */
    public function update(Request $request, $id): Supplier
    {
        $request->validate($this->validationRules());

        $supplier = Supplier::findOrFail($id);
        foreach (['supplier_name', 'supplier_email', 'supplier_phone', 'supplier_address', 'supplier_city', 'supplier_country',
            'supplier_organization', 'supplier_status', 'supplier_description', 'supplier_website_url'] as $field) {
            $supplier->{$field} = $request->input($field);
        }
        $supplier->updated_by = Auth::id();

        if ($request->hasfile('supplier_image')) {
            $file = $request->file('supplier_image');
            $filename = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path(public_upload_path('supplier_images')), $filename);
            $supplier->supplier_image = public_upload_url('supplier_images', $filename);
        }

        $supplier->supplier_code = 'SPL-'.$supplier->id;
        $supplier->save();

        return $supplier;
    }

    public function delete($id): Supplier
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();

        return $supplier;
    }
}
