<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCourierRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:couriers,email'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'level' => ['required', 'integer', 'min:1', 'max:5'],
            'vehicle_type' => ['nullable', 'string', Rule::in(['motorcycle', 'car', 'bicycle', 'truck', 'van'])],
            'vehicle_plate' => ['nullable', 'string', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
            'registered_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kurir wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'level.required' => 'Level kurir wajib diisi.',
            'level.min' => 'Level kurir minimal 1.',
            'level.max' => 'Level kurir maksimal 5.',
            'vehicle_type.in' => 'Tipe kendaraan tidak valid.',
        ];
    }
}
