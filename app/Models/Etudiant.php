<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $fillable = [
        'matricule',
        'nom',
        'prenom',
        'email',
        'telephone',
        'date_naissance',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('statut', 'actif');
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (empty($search)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($search) {
            $q->where('matricule', 'ilike', "%{$search}%")
              ->orWhere('nom', 'ilike', "%{$search}%")
              ->orWhere('prenom', 'ilike', "%{$search}%");
        });
    }
}