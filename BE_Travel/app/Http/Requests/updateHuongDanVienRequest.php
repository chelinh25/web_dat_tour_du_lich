<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class updateHuongDanVienRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'ho_va_ten'     =>'required|min:4|max:50',
            'email'         =>'required|email|exists:huong_dan_viens,email',
            'password'      =>'required|min:6|max:30',
            'ngon_ngu'      =>'nullable|string',
            'so_dien_thoai' =>'required|exists:huong_dan_viens,so_dien_thoai',
            'tinh_trang'    =>'required|boolean',
        ];
    }
    public function messages(): array
    {
        return [
            'id.required'         => 'ID của hướng dẫn là bắt buộc.',
            'id.exists'           => 'ID của hướng dẫn không tồn tại trong hệ thống.',
            'ho_va_ten.*'         =>"Họ và tên phải từ 4 đến 50 ký tự",
            'email.unique'        =>"Tài khoản đã tồn tại",
            'email.email'         =>"Định dạng email không đúng",
            'email.required'      =>"Nhập địa chỉ email",
            'password.*'          =>"Nhập mật khẩu từ 6 đến 30 ký tự",
            'so_dien_thoai.*'     =>"Số điện thoại có 10 chữ số.",
            'password.required'      => 'Mật khẩu là bắt buộc.',
            'ngon_ngu.string'        => 'Ngôn ngữ phải là một chuỗi ký tự.',
            'tinh_trang.boolean'     => 'Trạng thái phải là giá trị đúng hoặc sai.',
        ];
    }
}
