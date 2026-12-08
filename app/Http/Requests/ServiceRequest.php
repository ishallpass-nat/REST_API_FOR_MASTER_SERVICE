<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;


class ServiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|max:255',
            'price' => 'required|string',
            'duration_days' => 'required|string',
            'status' => 'required'
        ];
    }
    public function messages():array{
        return [
            'name.required' => "Nama customer harus diisi.",
            'name.max' => "nama Customer Maksimal 255 karakter",
            'description.required' => "Nama deskripsi harus diisi.",
            'price.required' => "harga harus diisi.",
            'duration_days.required' => "Durasi harus diisi.",
            'status.required' => "status harus diisi.",

            
        ];
    }
    
}
