<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            'category_id' => 'required|exists:categories,id',
            'gia_nhap' => 'required|numeric|min:0',
            'gia_ban' => 'required|numeric|min:0',
            'gia_sale' => 'nullable|numeric|min:0',
            'variants' => 'required|array|min:1',
            'variants.*.so_luong' => 'required|integer|min:0',
            'variants.*.gia_tri_bien_the' => 'required|array',
            'variants.*.gia_ban' => 'nullable|numeric|min:0',
            'variants.*.gia_sale' => 'nullable|numeric|min:0',
            'variants.*.hinh_anh' => 'nullable|array',
            'variants.*.hinh_anh.*' => 'image|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'ten.required' => 'Tên sản phẩm là bắt buộc.',
            'category_id.required' => 'Danh mục là bắt buộc.',
            'category_id.exists' => 'Danh mục được chọn không tồn tại.',
            'gia_nhap.required' => 'Giá nhập là bắt buộc.',
            'gia_ban.required' => 'Giá bán là bắt buộc.',
            'variants.required' => 'Phải có ít nhất một biến thể.',
            'variants.min' => 'Phải có ít nhất một biến thể.',
        ];
    }
}
