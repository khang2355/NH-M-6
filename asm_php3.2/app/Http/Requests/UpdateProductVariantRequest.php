<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductVariantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'gia_tri_bien_the' => 'required|array',
            'so_luong' => 'required|integer|min:0',
            'gia_ban' => 'nullable|numeric|min:0',
            'gia_sale' => 'nullable|numeric|min:0',
            'hinh_anh' => 'nullable|array',
            'hinh_anh.*' => 'image|max:5120',
            'xoa_hinh_anh' => 'nullable|array',
            'xoa_hinh_anh.*' => 'integer|exists:product_variant_images,id',
        ];
    }

    public function messages(): array
    {
        return [
            'gia_tri_bien_the.required' => 'Giá trị biến thể là bắt buộc.',
            'so_luong.required' => 'Số lượng là bắt buộc.',
            'so_luong.min' => 'Số lượng không được âm.',
            'xoa_hinh_anh.*.exists' => 'Hình ảnh được chọn không tồn tại.',
        ];
    }
}
