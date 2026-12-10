<?php

namespace App\Http\Requests\Cms;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validation for one website (CMS) module, shared by the admin screens and the
 * content API, so a record is checked the same way whichever way it is saved.
 *
 * Permission checks stay where they are (controller middleware in the admin,
 * token abilities plus permissions in the API), so authorize() allows.
 *
 * A subclass gives storeRules(), and updateRules($id) when editing differs
 * (e.g. an image required on create only, or a unique slug ignoring the record).
 */
abstract class CmsRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return $this->isUpdate() ? $this->updateRules($this->recordId()) : $this->storeRules();
    }

    abstract protected function storeRules(): array;

    protected function updateRules($id): array
    {
        return $this->storeRules();
    }

    public function isUpdate(): bool
    {
        return in_array($this->method(), ['PUT', 'PATCH'], true);
    }

    /** The id of the record being edited: the last route parameter ({id}, {service}, ...). */
    public function recordId(): ?string
    {
        $value = collect($this->route()?->parameters() ?? [])->last();

        return is_object($value) ? (string) $value->getKey() : ($value === null ? null : (string) $value);
    }
}
