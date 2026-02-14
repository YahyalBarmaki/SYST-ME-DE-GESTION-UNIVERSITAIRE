<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEnseignantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'matricule' => 'required|string|max:255|unique:enseignants,matricule,' . $this->route('enseignant')->id,
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone' => 'nullable|string|max:20',
            'grade' => 'required|string|max:255',
            'departement' => 'required|string|max:255',
            'statut' => 'sometimes|in:actif,inactif',
        ];
    }

    public function messages(): array
    {
        return [
            'matricule.required' => 'Le matricule est obligatoire.',
            'matricule.unique' => 'Ce matricule existe déjà.',
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être valide.',
            'grade.required' => 'Le grade est obligatoire.',
            'departement.required' => 'Le département est obligatoire.',
            'statut.in' => 'Le statut doit être actif ou inactif.',
        ];
    }
}