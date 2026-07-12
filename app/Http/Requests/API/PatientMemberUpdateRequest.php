<?php

namespace App\Http\Requests\API;

use Illuminate\Validation\Rule;
use App\Enums\MemberRelationshipTypeEnum;
use Illuminate\Foundation\Http\FormRequest;

class PatientMemberUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'relationship_type' => [
                Rule::enum(MemberRelationshipTypeEnum::class)
            ]
        ];
    }
}
