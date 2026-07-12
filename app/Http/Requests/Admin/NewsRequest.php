<?php

namespace App\Http\Requests\Admin;

use Carbon\Carbon;
use App\Enums\ModelStatusEnum;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Foundation\Http\FormRequest;

class NewsRequest extends FormRequest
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
            "title" => ["required", "string", "max:255"],
            "zh_title" => ["nullable", "string", "max:255"],
            "description" => ["required", "string"],
            "zh_description" => ["nullable", "string"],
            "cover_img_src" => ["nullable", "string"],
            "published_at" => ["required", 'date_format:Y/m/d H:i'],
            "news_category_id" => ["required", "exists:news_categories,id"],
            "model_status" => ["required", new Enum(ModelStatusEnum::class)]
        ];
    }
}
