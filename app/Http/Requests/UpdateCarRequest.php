<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCarRequest extends FormRequest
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
            'type' => 'required|min:3|max:255|string',
            'color' => 'required|min:3|max:255|string',
            'plate_number' => 'required|min:5|max:255|string',
            'model' => 'required|min:3|max:255|date|date_format:Y-m-d',
            'status' => 'required|min:3|max:255|string',
            'image' => 'min:6|max:255|image|mimes:jpeg,png,jpg,gif,svg',
            'lencese_image' => 'min:6|max:255|image|mimes:jpeg,png,jpg,gif,svg',
        ];
    }
}
