<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UsagerRequest extends FormRequest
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
            'email' => 'required|email',
            'password' => 'required',
            'nomUsager' => 'alpha_dash:ascii',
            'nom' => 'min:3',
            'prenom' => 'min:3',
        ];
    }

    public function messages()
    {
        return [
            'email.required' => 'The email is required',
            'email.email' => 'The email does not have the right format',
            'password.required' => 'The password is required',
            'nomUsager.alpha_dash:ascii' => 'The username must not have any special characters other than underscore',
            'nom.min' => 'The last name must have more than 3 characters',
            'prenom.min' => 'The first name must have more than 3 characters',
        ];
    }
}
