<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVariantTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ten' => 'required|string|max:255|unique:variant_types,ten,' . $this->route('id'),
        ];
    }

    public function messages(): array
    {
        return [
            'ten.required' => 'Tên loại biến thể là bắt buộc.',
            'ten.max' => 'Tên không được vượt quá 255 ký tự.',
            'ten.unique' => 'Tên loại biến thể đã tồn tại.',
        ];
    }
}
