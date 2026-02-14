<?php

namespace Database\Seeders;

use App\Models\Etudiant;
use Illuminate\Database\Seeder;

class EtudiantSeeder extends Seeder
{
    public function run(): void
    {
        $etudiants = [
            ['matricule' => 'ETU-2024-001', 'nom' => 'Diallo', 'prenom' => 'Amadou', 'email' => 'amadou.diallo@univ.sn', 'telephone' => '771234567', 'date_naissance' => '2000-03-15', 'statut' => 'actif'],
            ['matricule' => 'ETU-2024-002', 'nom' => 'Ndiaye', 'prenom' => 'Fatou', 'email' => 'fatou.ndiaye@univ.sn', 'telephone' => '772345678', 'date_naissance' => '2001-07-22', 'statut' => 'actif'],
            ['matricule' => 'ETU-2024-003', 'nom' => 'Sow', 'prenom' => 'Ibrahima', 'email' => 'ibrahima.sow@univ.sn', 'telephone' => '773456789', 'date_naissance' => '1999-11-08', 'statut' => 'actif'],
            ['matricule' => 'ETU-2024-004', 'nom' => 'Ba', 'prenom' => 'Mariama', 'email' => 'mariama.ba@univ.sn', 'telephone' => '774567890', 'date_naissance' => '2002-01-30', 'statut' => 'actif'],
            ['matricule' => 'ETU-2024-005', 'nom' => 'Fall', 'prenom' => 'Ousmane', 'email' => 'ousmane.fall@univ.sn', 'telephone' => '775678901', 'date_naissance' => '2000-09-12', 'statut' => 'actif'],
            ['matricule' => 'ETU-2024-006', 'nom' => 'Gueye', 'prenom' => 'Aissatou', 'email' => 'aissatou.gueye@univ.sn', 'telephone' => '776789012', 'date_naissance' => '2001-05-18', 'statut' => 'actif'],
            ['matricule' => 'ETU-2024-007', 'nom' => 'Sarr', 'prenom' => 'Moussa', 'email' => 'moussa.sarr@univ.sn', 'telephone' => '777890123', 'date_naissance' => '1998-12-25', 'statut' => 'inactif'],
            ['matricule' => 'ETU-2024-008', 'nom' => 'Sy', 'prenom' => 'Khady', 'email' => 'khady.sy@univ.sn', 'telephone' => '778901234', 'date_naissance' => '2001-04-02', 'statut' => 'actif'],
            ['matricule' => 'ETU-2024-009', 'nom' => 'Mbaye', 'prenom' => 'Cheikh', 'email' => 'cheikh.mbaye@univ.sn', 'telephone' => '779012345', 'date_naissance' => '2000-08-14', 'statut' => 'actif'],
            ['matricule' => 'ETU-2024-010', 'nom' => 'Diouf', 'prenom' => 'Awa', 'email' => 'awa.diouf@univ.sn', 'telephone' => '770123456', 'date_naissance' => '2002-06-20', 'statut' => 'actif'],
            ['matricule' => 'ETU-2024-011', 'nom' => 'Faye', 'prenom' => 'Abdoulaye', 'email' => 'abdoulaye.faye@univ.sn', 'telephone' => null, 'date_naissance' => '1999-02-28', 'statut' => 'actif'],
            ['matricule' => 'ETU-2024-012', 'nom' => 'Cissé', 'prenom' => 'Rama', 'email' => 'rama.cisse@univ.sn', 'telephone' => '771122334', 'date_naissance' => '2001-10-10', 'statut' => 'inactif'],
        ];

        foreach ($etudiants as $etudiant) {
            Etudiant::create($etudiant);
        }
    }
}