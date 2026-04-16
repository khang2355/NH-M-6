<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'ma_giao_dich' => 'nullable|string|max:255',
            'ghi_chu' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'ma_giao_dich.max' => 'Mã giao dịch không được vượt quá 255 ký tự.',
            'ghi_chu.max' => 'Ghi chú không được vượt quá 500 ký tự.',
        ];
    }
}
