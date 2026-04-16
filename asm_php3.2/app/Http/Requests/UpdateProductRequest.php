<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
        ];
    }
}
