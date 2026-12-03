<?php

namespace App\Http\Requests;

use App\Models\Livre;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LivreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['admin', 'bibliothecaire'], true);
    }

    public function rules(): array
    {
        $livre = $this->route('livre');

        return [
            'titre' => ['required', 'string', 'max:255'],
            'auteur_id' => ['required', 'integer', 'exists:auteurs,id'],
            'categorie_id' => ['required', 'integer', 'exists:categories,id'],
            'annee' => ['nullable', 'integer', 'min:0', 'max:'.now()->year],
            'nb_pages' => ['nullable', 'integer', 'min:1'],
            'isbn' => [
                'required',
                'string',
                'max:255',
                Rule::unique('livres', 'isbn')->ignore($livre instanceof Livre ? $livre->id : null),
            ],
            'resume' => ['nullable', 'string'],
            'couverture' => ['nullable', 'string', 'max:255'],
            'disponible' => ['sometimes', 'boolean'],
        ];
    }
}
