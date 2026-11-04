<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LivreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $livreId = $this->route('livre')?->id;

        return [
            'titre' => ['required', 'string', 'max:255'],
            'auteur_id' => ['required', 'integer', 'exists:auteurs,id'],
            'categorie_id' => ['required', 'integer', 'exists:categories,id'],
            'annee' => ['required', 'integer', 'min:0', 'max:2100'],
            'nb_pages' => ['nullable', 'integer', 'min:1'],
            'isbn' => ['nullable', 'string', 'max:255', 'unique:livres,isbn,'.($livreId ?? 'NULL')],
            'resume' => ['nullable', 'string'],
            'disponible' => ['nullable', 'boolean'],
        ];
    }
}
