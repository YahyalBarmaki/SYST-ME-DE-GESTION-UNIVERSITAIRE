<?php

namespace Database\Seeders;

use App\Models\Enseignant;
use Illuminate\Database\Seeder;

class EnseignantSeeder extends Seeder
{
    public function run(): void
    {
        $enseignants = [
            ['matricule' => 'ENS-2024-001', 'nom' => 'Thiam', 'prenom' => 'Mamadou', 'email' => 'mamadou.thiam@univ.sn', 'telephone' => '781234567', 'grade' => 'Professeur', 'departement' => 'Informatique', 'statut' => 'actif'],
            ['matricule' => 'ENS-2024-002', 'nom' => 'Kane', 'prenom' => 'Aminata', 'email' => 'aminata.kane@univ.sn', 'telephone' => '782345678', 'grade' => 'Maître de conférences', 'departement' => 'Mathématiques', 'statut' => 'actif'],
            ['matricule' => 'ENS-2024-003', 'nom' => 'Diop', 'prenom' => 'Oumar', 'email' => 'oumar.diop@univ.sn', 'telephone' => '783456789', 'grade' => 'Chargé de cours', 'departement' => 'Physique', 'statut' => 'actif'],
            ['matricule' => 'ENS-2024-004', 'nom' => 'Touré', 'prenom' => 'Fatoumata', 'email' => 'fatoumata.toure@univ.sn', 'telephone' => '784567890', 'grade' => 'Professeur', 'departement' => 'Informatique', 'statut' => 'actif'],
            ['matricule' => 'ENS-2024-005', 'nom' => 'Camara', 'prenom' => 'Boubacar', 'email' => 'boubacar.camara@univ.sn', 'telephone' => '785678901', 'grade' => 'Assistant', 'departement' => 'Chimie', 'statut' => 'actif'],
            ['matricule' => 'ENS-2024-006', 'nom' => 'Bâ', 'prenom' => 'Sokhna', 'email' => 'sokhna.ba@univ.sn', 'telephone' => '786789012', 'grade' => 'Maître de conférences', 'departement' => 'Lettres', 'statut' => 'actif'],
            ['matricule' => 'ENS-2024-007', 'nom' => 'Seck', 'prenom' => 'Aliou', 'email' => 'aliou.seck@univ.sn', 'telephone' => null, 'grade' => 'Vacataire', 'departement' => 'Droit', 'statut' => 'inactif'],
            ['matricule' => 'ENS-2024-008', 'nom' => 'Ndour', 'prenom' => 'Mame', 'email' => 'mame.ndour@univ.sn', 'telephone' => '788901234', 'grade' => 'Chargé de cours', 'departement' => 'Économie', 'statut' => 'actif'],
        ];

        foreach ($enseignants as $enseignant) {
            Enseignant::create($enseignant);
        }
    }
}