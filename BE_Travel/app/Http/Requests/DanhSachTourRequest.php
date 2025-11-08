<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DanhSachTourRequest extends FormRequest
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
            'tinh_trang'        => 'required|boolean',
        ];
    }
    public function messages(): array
    {
        return [
            
            'ten_tour.required'             => 'Tên tour là bắt buộc.',
            'hinh_anh.required'             => 'Hình ảnh là bắt buộc.',
            'mo_ta.required'                => 'Mô tả là bắt buộc.',
            'lich_trinh.required'           => 'Lịch trình là bắt buộc.',
            'gia_tour.required'             => 'Giá tour là bắt buộc.',
            'gia_tour.numeric'              => 'Giá tour phải là một số.',
            'tinh_trang.required'           => 'Tình trạng là bắt buộc.',
            'tinh_trang.boolean'            => 'Tình trạng phải là giá trị true/false.',
        ];
    }
}
