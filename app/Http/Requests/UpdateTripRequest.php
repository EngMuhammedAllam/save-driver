<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTripRequest extends FormRequest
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
            'number' => 'required|unique:trips|string|min:1|max:255',
            'destance' => 'required|min:1|max:255|string',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'car_id' => 'required|exists:cars,id',
            'driver_id' => 'required|exists:drivers,id',
            'start_address' => 'required|string|max:255|min:3',
            'end_address' => 'required|string|max:255|min:3|',
        ];
    }
}
