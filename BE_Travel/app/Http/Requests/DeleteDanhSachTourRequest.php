<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeleteDanhSachTourRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'        =>'required|exists:danh_sach_tours,id'
        ];
    }
    public function messages(): array
    {
        return [
            'id.required' => 'ID của danh sách tour là bắt buộc.',
            'id.exists'   => 'ID của danh sách tour không tồn tại trong hệ thống.',
        ];
    }
}
