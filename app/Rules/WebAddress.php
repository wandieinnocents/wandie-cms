<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

/**
 * Accepts addresses the way people type them: www.example.com, example.com or
 * https://www.example.com/page. Anything that is not an http(s) website, such as
 * javascript:alert(1), is rejected.
 */
class WebAddress implements Rule
{
    public function passes($attribute, $value)
    {
        return is_string($value)
            && preg_match('~^(https?://)?([a-z0-9]([a-z0-9-]*[a-z0-9])?\.)+[a-z]{2,}(:\d{1,5})?([/?#]\S*)?$~i', $value) === 1;
    }

    public function message()
    {
        return 'Enter a valid web address, such as www.example.com.';
    }
}
