<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LivreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $livreId = $this->route('livre')?->id;
        $isbnUnique = Rule::unique('livres', 'isbn');

        if ($livreId !== null) {
            $isbnUnique->ignore($livreId);
        }

        return [
            'titre' => ['required', 'string', 'max:255'],
            'auteur_id' => ['required', 'integer', 'exists:auteurs,id'],
            'editeur_id' => ['nullable', 'integer', 'exists:editeurs,id'],
            'categorie_id' => ['required', 'integer', 'exists:categories,id'],
            'annee' => ['nullable', 'integer', 'min:1450', 'max:'.now()->year],
            'nb_pages' => ['nullable', 'integer', 'min:1'],
            'isbn' => ['nullable', 'string', 'max:20', $isbnUnique],
            'resume' => ['nullable', 'string'],
            'couverture' => ['nullable', 'image', 'max:5120'],
            'disponible' => ['nullable', 'boolean'],
            'nouveaute' => ['nullable', 'boolean'],
        ];
    }
}
