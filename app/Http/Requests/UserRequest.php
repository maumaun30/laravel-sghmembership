<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            'roles' => ['required', 'string'],
            'user_fname' => ['required', 'string'],
            'user_lname' => ['required', 'string'],

        ];
    }

    public function messages()
    {
        return [
            'roles.required' => 'The role name field is required.',
            'user_fname.required' => 'The first name field is required.',
            'user_lname.required' => 'The last name field is required.',

        ];
    }
}



