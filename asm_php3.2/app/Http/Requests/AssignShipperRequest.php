<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignShipperRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'shipper_id' => 'required|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'shipper_id.required' => 'Nhân viên giao hàng là bắt buộc.',
            'shipper_id.exists' => 'Nhân viên không tồn tại.',
        ];
    }
}
