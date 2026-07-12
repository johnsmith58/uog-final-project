<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Request;

class ListParamRequest extends FormRequest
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
        return [];
        // return [
        //     "page" => ["required", "int"],
        //     "per_page" => ["required", "int"],
        //     "keyword" => ["nullable", "string"],
        //     "order_by" => ["required", "in:desc,asc,DESC,ASC"],
        //     "sort_by" => ["nullable"],
        // ];
    }

    protected function failedValidation(Validator $validator)
    {
        $url = $this->getRedirectUrl();

        $response = redirect($url)
            ->withInput();

        throw new HttpResponseException($response);
    }

    protected function getRedirectUrl()
    {
        return route(\Request::route()->getName(), [
            "per_page" => Config::get('systems.default_paginate'),
            "order_by" => "desc",
            "page" => 1
        ]);
    }
}
