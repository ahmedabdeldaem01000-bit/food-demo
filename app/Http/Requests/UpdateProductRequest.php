<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        $image = config('media.images.product');

        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'image' => [
                'sometimes',
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:'.(int) $image['max_upload_kilobytes'],
                Rule::dimensions()
                    ->maxWidth((int) $image['max_upload_width'])
                    ->maxHeight((int) $image['max_upload_height']),
            ],
            'description' => ['sometimes', 'string'],
            'ingredients' => ['sometimes', 'array'],
            'ingredients.*.name' => ['sometimes', 'string'],
            'kcal' => ['sometimes', 'string'],
            'review' => ['sometimes', 'string'],
            'price' => ['sometimes', 'numeric', 'min:0.01'],
            'category_id' => ['sometimes', 'exists:categories,id'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'image.image' => 'الملف المرفوع يجب أن يكون صورة.',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 5 ميجابايت.',
            'image.dimensions' => 'أبعاد الصورة أكبر من الحد المسموح.',
        ];
    }
}
