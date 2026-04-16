<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ten' => 'required|string|max:255',
            'mo_ta' => 'nullable|string',
            'hinh_anh' => 'nullable|image|max:5120',
            'variant_types' => 'nullable|array',
            'variant_types.*' => 'exists:variant_types,id',
        ];
    }

    public function messages(): array
    {
        return [
            'ten.required' => 'Tên danh mục là bắt buộc.',
            'ten.max' => 'Tên danh mục không được vượt quá 255 ký tự.',
            'hinh_anh.image' => 'Hình ảnh phải là định dạng ảnh.',
            'hinh_anh.max' => 'Hình ảnh không được vượt quá 5MB.',
            'variant_types.*.exists' => 'Loại biến thể được chọn không tồn tại.',
        ];
    }
}
