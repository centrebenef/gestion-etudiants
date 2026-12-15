<?php

namespace App\Http\Requests;

use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Student $student */
        $student = $this->route('student');

        return [
            'matricule' => [
                'required',
                'string',
                'max:50',
                Rule::unique('students', 'matricule')->ignore($student->getKey()),
            ],
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'date_naissance' => ['required', 'date', 'before:today'],
            'sexe' => ['required', Rule::in(['M', 'F'])],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student->getKey()),
            ],
            'telephone' => ['required', 'string', 'max:30'],
            'adresse' => ['nullable', 'string', 'max:255'],
            'filiere' => ['required', 'string', 'max:100'],
            'date_inscription' => ['required', 'date', 'after_or_equal:date_naissance', 'before_or_equal:today'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'string' => 'Le champ :attribute doit être un texte valide.',
            'date' => 'Le champ :attribute doit être une date valide.',
            'before' => 'Le champ :attribute doit être antérieur à aujourd’hui.',
            'after_or_equal' => 'La date d’inscription doit être postérieure ou égale à la date de naissance.',
            'before_or_equal' => 'Le champ :attribute ne peut pas être dans le futur.',            'email' => 'Le champ :attribute doit être une adresse email valide.',
            'unique' => 'Cette valeur est déjà utilisée par un autre étudiant.',
            'in' => 'La valeur sélectionnée pour :attribute est invalide.',
            'max' => 'Le champ :attribute ne peut pas dépasser :max caractères.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'matricule' => 'matricule',
            'nom' => 'nom',
            'prenom' => 'prénom',
            'date_naissance' => 'date de naissance',
            'sexe' => 'sexe',
            'email' => 'email',
            'telephone' => 'téléphone',
            'adresse' => 'adresse',
            'filiere' => 'filière',
            'date_inscription' => 'date d’inscription',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'matricule' => mb_strtoupper(trim((string) $this->input('matricule'))),
            'nom' => trim((string) $this->input('nom')),
            'prenom' => trim((string) $this->input('prenom')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'telephone' => trim((string) $this->input('telephone')),
            'adresse' => $this->filled('adresse') ? trim((string) $this->input('adresse')) : null,
            'filiere' => trim((string) $this->input('filiere')),
        ]);
    }
}
