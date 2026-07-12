<?php

namespace App\Http\Requests\API;

use App\Models\User;
use App\Enums\VerifyTypeEnum;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use App\Enums\VerificationCodeTypeEnum;
use App\Enums\MemberRelationshipTypeEnum;
use App\Models\PatientMember;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Http\FormRequest;

class VerifyRequest extends FormRequest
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
            'verification_type' => ['required', 'string', Rule::enum(VerifyTypeEnum::class)],
            'verify_type' => ['required', Rule::enum(VerificationCodeTypeEnum::class)],
            'relationship_type' => [
                'nullable',
                'required_if:verify_type,NEWMEMBER',
                Rule::enum(MemberRelationshipTypeEnum::class)
            ],
            'user_login' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {

                    $verificationType = $this->input('verification_type');
                    $validator = Validator::make(["verify_type" => $this->input('verify_type')], [
                        "verify_type" => ['required', 'string', Rule::enum(VerificationCodeTypeEnum::class)]
                    ]);
                    if ($validator->fails()) {
                        $fail(__('auth.selectd_verify_type_is_invalid'));
                    } else {
                        $verifyType = VerificationCodeTypeEnum::from($this->input('verify_type'));
                        if ($verificationType === 'email') {
                            if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                                $fail(__('auth.user_login_must_be_email'));
                            } else {
                                if ($verifyType == VerificationCodeTypeEnum::Register) {
                                    // Unique email validation
                                    $uniqueEmailRule = Rule::unique('users', 'email')->where('is_reg', true)->whereNull('deleted_at');
                                    if ($this->user) {
                                        $uniqueEmailRule->ignore($this->user->id);
                                    }
                                    $validator = Validator::make([$attribute => $value], [$attribute => $uniqueEmailRule]);
                                    if ($validator->fails()) {
                                        $fail(__('auth.email_has_already_taken'));
                                    }
                                }
                                if($verifyType == VerificationCodeTypeEnum::NewMember)
                                {
                                    $existEmailRule = Rule::exists('users', 'email')->whereNull('deleted_at');
                                    $validator = Validator::make([$attribute => $value], [$attribute => $existEmailRule]);
                                    if ($validator->fails()) {
                                        $fail(__('auth.email_no_exists'));
                                    }
                                    $user = User::where('email', $value)->first();
                                    if($user)
                                    {
                                        $auth = auth()->user();
                                        $aleadyMember = PatientMember::where('member_id', $user->id)->where('user_id', $auth->id)->first();
                                        if($aleadyMember)
                                        {
                                            $fail(__('auth.patient_member_already_added'));
                                        }

                                        //restric to add member by myself
                                        if($user->id == $auth->id)
                                        {
                                            $fail(__('auth.cannot_add_yourself_as_member'));
                                        }
                                    }
                                }
                            }
                        }
                        if ($verificationType === 'phone_number') {
                            if (!preg_match('/^\+?[1-9]\d{1,14}$/', $value)) {
                                $fail(__('auth.user_login_must_be_phone'));
                            } else {
                                if ($verifyType == VerificationCodeTypeEnum::Register) {
                                    // Unique phone number validation
                                    $uniquePhoneRule = Rule::unique('users', 'phone_number')->whereNull('deleted_at');
                                    if ($this->user) {
                                        $uniquePhoneRule->ignore($this->user->id);
                                    }
                                    $validator = Validator::make([$attribute => $value], [$attribute => $uniquePhoneRule]);
                                    if ($validator->fails()) {
                                        $fail(__('auth.phone_number_has_already_taken'));
                                    }
                                }
                                if($verifyType == VerificationCodeTypeEnum::NewMember)
                                {
                                    $existPhoneRule = Rule::exists('users', 'phone_number')->whereNull('deleted_at');
                                    $validator = Validator::make([$attribute => $value], [$attribute => $existPhoneRule]);
                                    if ($validator->fails()) {
                                        $fail(__('auth.phone_number_no_exist'));
                                    }
                                    $user = User::where('phone_number', $value)->first();
                                    if($user)
                                    {
                                        $auth = auth()->user();
                                        $aleadyMember = PatientMember::where('member_id', $user->id)->where('user_id', $auth->id)->first();
                                        if($aleadyMember)
                                        {
                                            $fail(__('auth.patient_member_already_added'));
                                        }

                                        //restric to add member by myself
                                        if($user->id == $auth->id)
                                        {
                                            $fail(__('auth.cannot_add_yourself_as_member'));
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            ]
        ];
    }
}
