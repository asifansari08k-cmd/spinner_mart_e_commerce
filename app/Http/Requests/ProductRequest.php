<?php

namespace App\Http\Requests;

use App\Models\Brand;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Tag;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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

        $sku = $this->method() === "PUT" ? "required|string|max:255|unique:products,sku_code," . $this->product->id : "required|string|max:255|unique:products,sku_code";
        $thumbnail = $this->method() === "PUT" ? "nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048" : "required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048";
        $catalogValue = function (string $modelClass) {
            return function ($attribute, $value, $fail) use ($modelClass) {
                if (!is_string($value) && !is_int($value)) {
                    $fail("The {$attribute} must be an existing selection or a new name.");
                    return;
                }

                $value = trim((string) $value);
                if ($value === '') {
                    $fail("The {$attribute} field is required.");
                    return;
                }

                if (preg_match('/^id:(\d+)$/', $value, $matches)) {
                    if ($modelClass::query()->whereKey($matches[1])->exists()) {
                        return;
                    }

                    $fail("The selected {$attribute} is invalid.");
                    return;
                }

                if (ctype_digit($value) && $modelClass::query()->whereKey($value)->exists()) {
                    return;
                }

                $name = str_starts_with($value, 'name:') ? substr($value, 5) : $value;
                if (
                    $name === ''
                    || mb_strlen($name) > 255
                    || !preg_match('/[\pL\pN]/u', $name)
                ) {
                    $fail("The {$attribute} must be a valid name.");
                }
            };
        };

        return [
            /* =========================
                Products table
             ========================= */
            'name' => "required|string|max:255",
            'short_description' => "required",
            'product_sku' =>  $sku,
            'category' => ['required', $catalogValue(Category::class)],
            'sub_category' => ['required', $catalogValue(SubCategory::class)],
            'buying_price' => "nullable|numeric|min:0",
            'selling_price' => "required|numeric|min:0",
            'brand' => ['nullable', $catalogValue(Brand::class)],
            'thumbnail' =>  $thumbnail,
            'gallery_images.*' => 'nullable|image|max:2048',
            'deleted_gallery_ids' => 'nullable|string',
            'tags' => 'nullable|array',
            'tags.*' => [$catalogValue(Tag::class)],
            'is_active' => 'nullable|boolean',
            'is_deal_of_the_day' => 'nullable|boolean',
            'is_trending' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            "image.max" => "The image size must not exceed 2MB.",
            "category.required" => "The category field is required.",
            "image.mimes" => "Only jpeg, png, jpg, gif, webp, svg files are allowed.",
        ];
    }
}
