<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeleteKhachHangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
             'id'        =>'required|exists:khach_hangs,id'
        ];
    }
    public function messages(): array
    {
        return [
            'id.required' => 'ID của khách hàng là bắt buộc.',
            'id.exists'   => 'ID của khách hàng không tồn tại trong hệ thống.',
        ];
    }
}
