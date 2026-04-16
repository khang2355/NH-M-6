<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'trang_thai_don_hang' => 'required|in:pending,preparing,awaiting_carrier',
            'ghi_chu' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'trang_thai_don_hang.required' => 'Trạng thái đơn hàng là bắt buộc.',
            'trang_thai_don_hang.in' => 'Trạng thái không hợp lệ.',
        ];
    }
}
