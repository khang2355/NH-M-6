<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductVariantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
            'gia_tri_bien_the' => 'required|array',
            'so_luong' => 'required|integer|min:0',
            'gia_ban' => 'nullable|numeric|min:0',
            'gia_sale' => 'nullable|numeric|min:0',
            'hinh_anh' => 'nullable|array',
            'hinh_anh.*' => 'image|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => 'Sản phẩm là bắt buộc.',
            'product_id.exists' => 'Sản phẩm không tồn tại.',
            'gia_tri_bien_the.required' => 'Giá trị biến thể là bắt buộc.',
            'so_luong.required' => 'Số lượng là bắt buộc.',
            'so_luong.min' => 'Số lượng không được âm.',
        ];
    }
}
