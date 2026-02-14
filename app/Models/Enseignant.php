<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Enseignant extends Model
{
    protected $fillable = [
        'matricule',
        'nom',
        'prenom',
        'email',
        'telephone',
        'grade',
        'departement',
        'statut',
    ];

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
              ->orWhere('prenom', 'ilike', "%{$search}%")
              ->orWhere('departement', 'ilike', "%{$search}%");
        });
    }
}