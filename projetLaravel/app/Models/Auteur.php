<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Auteur extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'annee_naissance',
        'nationalite',
        'biographie',
    ];

    protected function casts(): array
    {
        return [
            'annee_naissance' => 'integer',
        ];
    }

    protected function nomComplet(): Attribute
    {
        return Attribute::get(fn () => trim(($this->prenom ?? '').' '.$this->nom));
    }

    public function livres(): HasMany
    {
        return $this->hasMany(Livre::class);
    }
}
