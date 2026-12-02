<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Auteur extends Model
{
    use HasFactory;

    protected $table = 'auteurs';

    protected $fillable = [
        'nom',
        'prenom',
        'nationalite',
        'date_naissance',
        'biographie',
        'photo',
    ];

    protected function casts(): array
    {
        return ['date_naissance' => 'date'];
    }

    public function livres(): HasMany
    {
        return $this->hasMany(Livre::class, 'auteur_id');
    }

    public function getNomCompletAttribute(): string
    {
        return trim($this->prenom.' '.$this->nom);
    }
}
