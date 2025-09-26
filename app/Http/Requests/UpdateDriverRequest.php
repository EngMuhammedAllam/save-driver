<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDriverRequest extends FormRequest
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
            'name' => 'required|min:3|max:255|string',
            'gender' => 'in:male,female',
            'birth_date' => 'required|date|max:255|date_format:Y-m-d',
            'national_id' => 'required|min:6|max:255|string',
            'passport' => 'required|min:6|max:255|string',
            'address' => 'required|min:6|max:255|string',
            'phone' => 'required|min:6|max:50|string',
            'email' => 'required|email|max:255|string',
            'license' => 'required|min:6|max:255|string',
            'nationality' => 'required|max:50|string',
            'family_phone' => 'required|min:6|max:20|string',
            'family_address' => 'required|min:6|max:255|string',
            'image' => 'min:6|max:255|image|mimes:jpeg,png,jpg,gif,svg',
            'lencese_image' => 'min:6|max:255|image|mimes:jpeg,png,jpg,gif,svg',
        ];
    }
}
