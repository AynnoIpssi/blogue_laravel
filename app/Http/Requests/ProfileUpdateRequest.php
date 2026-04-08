<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */

    //Fonction des Règle pour mes champs user-----------------------------------------------------------------------------------------> 
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'picture_profil' => ['nullable' , 'image', 'max:2048'],
            'description' => ['nullable', 'string', 'max:400'],
            'email' => ['required', 'string', 'lowercase','email', 'max:255', Rule::unique(User::class)->ignore($this->user()->id), ],
        ];
    }
}
