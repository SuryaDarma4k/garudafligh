<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePassengerDetailRequest extends FormRequest
{
    
    public function rules(): array
    {
        return [
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'passengers' => 'required|array|min:1',
            'passengers.*.name' => 'required',
            'passengers.*.date_of_birth' => 'required',
            'passengers.*.nationality' => 'required',
        ];
    }

    public function attributes()
    {
        return [
            'passengers.*.name' => 'Passenger name',
            'passengers.*.date_of_birth' => 'Passanger date of birth',
            'passengers.*.nationality' => 'Passanger nationality',
        ];
    }

    public function messages()
    {
        return[
            'passengers.*.name.required' => ':attribute field is required.',
            'passengers.*.date_of_birth.required' => ':attribute field is required.',
            'passengers.*.nationality.required' => ':attribute field is required.',
        ];
    }
}
