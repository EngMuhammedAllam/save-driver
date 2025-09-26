<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCarRequest extends FormRequest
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
            'model' => 'required|min:3|max:255|date',
            'status' => 'required|min:3|max:255|string',
            'image' => 'required|image',
            'lencese_image' => 'required|image',
        ];
    }
}
