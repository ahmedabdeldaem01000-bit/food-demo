<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:'.(int) $image['max_upload_kilobytes'],
                Rule::dimensions()
                    ->maxWidth((int) $image['max_upload_width'])
                    ->maxHeight((int) $image['max_upload_height']),
            ],
            'description' => ['required', 'string'],
            'ingredients' => ['required', 'array'],
            'ingredients.*.name' => ['required', 'string'],
            'kcal' => ['required', 'string'],
            'review' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'category_id' => ['required', 'exists:categories,id'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'اسم المنتج مطلوب.',
            'image.image' => 'الملف المرفوع يجب أن يكون صورة.',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 5 ميجابايت.',
            'image.dimensions' => 'أبعاد الصورة أكبر من الحد المسموح.',
            'description.required' => 'الوصف مطلوب.',
            'ingredients.required' => 'المكونات مطلوبة.',
            'kcal.required' => 'عدد السعرات مطلوب.',
            'price.required' => 'السعر مطلوب.',
            'price.numeric' => 'السعر يجب أن يكون رقمًا.',
            'category_id.required' => 'اختر التصنيف.',
            'category_id.exists' => 'التصنيف المختار غير موجود.',
        ];
    }
}
