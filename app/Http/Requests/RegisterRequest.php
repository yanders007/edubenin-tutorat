<?php

namespace App\Http\Requests;

use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'telephone' => 'nullable|string|max:20',
            'photo_path' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'role' => ['required', 'string', Rule::in(Role::ROLES)], // validation sur le nom du rôle
            'birthdate'   => 'required|date_format:Y-m-d',
        ];
    }

    public function messages(): array
    {
        return [
            'firstname.required' => 'Le prénom est obligatoire.',
            'lastname.required'  => 'Le nom est obligatoire.',
            'email.required'     => "L'email est obligatoire.",
            'email.email'        => "L'email doit être valide.",
            'email.unique'       => "Cet email est déjà utilisé.",
            'password.required'  => "Le mot de passe est obligatoire.",
            'password.confirmed' => "Le mot de passe et sa confirmation ne correspondent pas.",
            'role.required'      => "Le rôle est obligatoire.",
            'role.in'            => "Le rôle sélectionné est invalide.",
            'birthdate.required' => "La date de naissance est obligatoire.",
            'birthdate.date_format' => "Le format de la date de naissance est invalide. Utilisez YYYY-MM-DD.",
        ];
    }
}
