<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class upDateKhachHangRequest extends FormRequest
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
            'email'         =>'required|email|exists:khach_hangs,email',
            'ghi_chu'      =>'required|min:6|max:30',
            'so_dien_thoai' =>'required|digits:10|exists:khach_hangs,so_dien_thoai',
            'ngay_sinh'     =>'required|date',
            'cccd'          =>'required|digits:10|exists:khach_hangs,cccd',
            'gioi_tinh'     =>'required|boolean',
            'quoc_tich'     =>'required|max:30',
        ];
    }
    public function messages()
    {
        return [
            'ho_va_ten.*'         =>"Họ và tên phải từ 4 đến 50 ký tự",
            'email.unique'        =>"Tài khoản đã tồn tại",
            'email.email'         =>"Định dạng email không đúng",
            'email.required'      =>"Nhập địa chỉ email",
            'ghi_chu.*'          =>"Hãy thêm ghi chú để biết rõ khách hàng",
            'so_dien_thoai.*'     =>"Số điện thoại có 10 chữ số.",
            'cccd.*'              =>"Căn Cước Công Dân có 10 chữ số.",
            'ngay_sinh'           =>"Ngày sinh theo năm/tháng/ngày",
            'gioi_tinh.required'  =>"Nhập giới tính",
            'gioi_tinh.boolean'   =>"Giới tính Nam hoặc Nữ ...",
            'quoc_tich.*'         =>"Họ và tên tối thiểu 30 ký tự",

        ];
    }
}
