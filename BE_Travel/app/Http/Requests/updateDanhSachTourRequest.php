<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class updateDanhSachTourRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ten_tour'          => 'required|string|max:255',
            'hinh_anh'          => 'required|string',
            'mo_ta'             => 'required|string',
            'lich_trinh'        => 'required|string',
            'gia_tour'          => 'required|numeric',
            'ngay_bat_dau'      => 'required|date',
            'ngay_ket_thuc'     => 'required|date|after_or_equal:ngay_bat_dau',
            'so_nguoi_toi_da'   => 'required|integer|min:1',
            'tinh_trang'        => 'required|boolean',
        ];
    }
    public function messages(): array
    {
        return [
            'id.required'                   => 'ID của danh sách tour là bắt buộc.',
            'id.exists'                     => 'ID của danh sách tour không tồn tại trong hệ thống.',
            'ten_tour.required'             => 'Tên tour là bắt buộc.',
            'hinh_anh.required'             => 'Hình ảnh là bắt buộc.',
            'mo_ta.required'                => 'Mô tả là bắt buộc.',
            'lich_trinh.required'           => 'Lịch trình là bắt buộc.',
            'gia_tour.required'             => 'Giá tour là bắt buộc.',
            'gia_tour.numeric'              => 'Giá tour phải là một số.',
            'ngay_bat_dau.required'         => 'Ngày bắt đầu là bắt buộc.',
            'ngay_ket_thuc.required'        => 'Ngày kết thúc là bắt buộc.',
            'ngay_ket_thuc.after_or_equal'  => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu.',
            'so_nguoi_toi_da.required'      => 'Số người tối đa là bắt buộc.',
            'so_nguoi_toi_da.integer'       => 'Số người tối đa phải là số nguyên.',
            'tinh_trang.required'           => 'Tình trạng là bắt buộc.',
            'tinh_trang.boolean'            => 'Tình trạng phải là giá trị true/false.',
        ];
    }
}
