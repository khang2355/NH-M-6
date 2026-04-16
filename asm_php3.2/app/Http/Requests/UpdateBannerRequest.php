<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vi_tri' => 'required|integer|in:1,2,3',
            'hinh_anh' => 'nullable|image|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'vi_tri.required' => 'Vị trí là bắt buộc.',
            'vi_tri.in' => 'Vị trí không hợp lệ.',
            'hinh_anh.image' => 'Hình ảnh phải là định dạng ảnh.',
            'hinh_anh.max' => 'Hình ảnh không được vượt quá 5MB.',
        ];
    }
}
