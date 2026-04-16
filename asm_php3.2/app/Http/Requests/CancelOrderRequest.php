<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CancelOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'ghi_chu_huy' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'ghi_chu_huy.max' => 'Lý do hủy không được vượt quá 500 ký tự.',
        ];
    }
}
