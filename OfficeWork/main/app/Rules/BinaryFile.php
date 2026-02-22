<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class BinaryFile implements Rule
{

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        return !preg_match('/[^\x20-\x7E\t\r\n]/', $value);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The file contains binary data and is not allowed.';
    }
}
