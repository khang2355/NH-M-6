<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hinh_anh' => 'required|image',
            'vi_tri' => 'required|integer|in:1,2,3',
        ];
    }

    public function messages(): array
    {
        return [
            'hinh_anh.required' => 'Hình ảnh là bắt buộc.',
            'hinh_anh.image' => 'Hình ảnh phải là định dạng ảnh.',
            'vi_tri.required' => 'Vị trí là bắt buộc.',
            'vi_tri.in' => 'Vị trí không hợp lệ.',
        ];
    }
}
