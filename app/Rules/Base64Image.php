<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Base64Image implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Check if the base64 string is valid
        $exploded = explode(',', $value);
        if (count($exploded) < 2) {
            $fail('The :attribute is not a valid base64 encoded string.');
            return;
        }

        $decoded = base64_decode($exploded[1], true);
        if (!$decoded) {
            $fail('The :attribute is not a valid base64 encoded string.');
            return;
        }

        // Check if the decoded data is an image
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_buffer($finfo, $decoded);
        finfo_close($finfo);

        $validImageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($mimeType, $validImageTypes)) {
            $fail('The :attribute must be a valid image (jpeg, png, gif, webp).');
        }
    }
}
