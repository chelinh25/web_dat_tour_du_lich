<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateKhachHangRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ho_va_ten'     =>'required|min:4|max:50',
            'email'         =>'required|email|unique:khach_hangs,email',
            'password'      =>'required|min:6|max:30',
            'so_dien_thoai' =>'required|digits:10|unique:khach_hangs,so_dien_thoai',
            'ngay_sinh'     =>'required|date',
            'cccd'          =>'required|digits:12|unique:khach_hangs,cccd',
            'gioi_tinh'     =>'required|boolean',
            'quoc_tich'     =>'required|max:50',
            'ghi_chu'       =>'required',
        ];
    }
    public function messages()
    {
        return [
            'ho_va_ten.*'         =>"Họ và tên phải từ 4 đến 50 ký tự",
            'email.unique'        =>"Tài khoản đã tồn tại",
            'email.email'         =>"Định dạng email không đúng",
            'email.required'      =>"Nhập địa chỉ email",
            'password.*'          =>"Nhập mật khẩu từ 6 đến 30 ký tự",
            'so_dien_thoai.*'     =>"Số điện thoại có 10 chữ số.",
            'cccd.*'              =>"Căn Cước Công Dân có 12 chữ số.",
            'ngay_sinh'           =>"Ngày sinh theo năm/tháng/ngày",
            'gioi_tinh.required'  =>"Nhập giới tính",
            'gioi_tinh.boolean'   =>"Giới tính Nam hoặc Nữ ...",
            'quoc_tich.*'         =>"Quốc tịch tối đa 50 ký tự",
            'ghi chu.*'           =>"",

        ];
    }
}
