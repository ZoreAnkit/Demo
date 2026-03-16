<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class DoctorRequest extends FormRequest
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
            'specialization' => 'required|string|max:255',
            'clinic_id' => 'nullable|exists:clinics,id',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Doctor name is required',
            'name.string' => 'Doctor name must be a string',
            'name.max' => 'Doctor name cannot exceed 255 characters',
            'specialization.required' => 'Specialization is required',
            'specialization.string' => 'Specialization must be a string',
            'specialization.max' => 'Specialization cannot exceed 255 characters',
            'clinic_id.exists' => 'The selected clinic does not exist',
        ];
    }


}
