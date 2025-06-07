<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReservationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return true; // Vous pouvez mettre ici la logique d'autorisation si nécessaire
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'depart' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'telephone' => 'required|string|max:255',
            'options' => 'required|string|max:255',
            'prix' => 'required|numeric',
        ];
    }
}
