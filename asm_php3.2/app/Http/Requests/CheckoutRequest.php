<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'ten_nguoi_nhan' => 'required|string|max:255',
            'email_nguoi_nhan' => 'required|email|max:255',
            'so_dien_thoai_nguoi_nhan' => 'required|string|max:20',
            'dia_chi_nguoi_nhan' => 'required|string|max:1000',
            'ghi_chu' => 'nullable|string|max:1000',
            'phuong_thuc_thanh_toan' => 'required|in:cod,bank_transfer',
            'ma_giao_dich' => 'nullable|string|max:255',
            'ghi_chu_thanh_toan' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'ten_nguoi_nhan.required' => 'Tên người nhận là bắt buộc.',
            'email_nguoi_nhan.required' => 'Email người nhận là bắt buộc.',
            'email_nguoi_nhan.email' => 'Email không hợp lệ.',
            'so_dien_thoai_nguoi_nhan.required' => 'Số điện thoại người nhận là bắt buộc.',
            'dia_chi_nguoi_nhan.required' => 'Địa chỉ người nhận là bắt buộc.',
            'phuong_thuc_thanh_toan.required' => 'Phương thức thanh toán là bắt buộc.',
            'phuong_thuc_thanh_toan.in' => 'Phương thức thanh toán không hợp lệ.',
        ];
    }
}
