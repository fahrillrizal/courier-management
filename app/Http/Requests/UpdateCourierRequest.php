<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourierRequest extends FormRequest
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
        $courierId = $this->route('courier');

        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('couriers')->ignore($courierId)],
            'phone' => ['sometimes', 'required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'level' => ['sometimes', 'required', 'integer', 'min:1', 'max:5'],
            'vehicle_type' => ['nullable', 'string', Rule::in(['motorcycle', 'car', 'bicycle', 'truck', 'van'])],
            'vehicle_plate' => ['nullable', 'string', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
            'registered_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Email sudah terdaftar.',
            'level.min' => 'Level kurir minimal 1.',
            'level.max' => 'Level kurir maksimal 5.',
        ];
    }
}
