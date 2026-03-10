<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FonctionSeeder extends Seeder
{
    public function run(): void
    {
        $fonctions = [
            ['nom' => 'Maire', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Secrétaire Municipal', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Directeur Général des Services', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Directeur des Ressources Humaines', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Chef de Service', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Agent Administratif', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Technicien Informatique', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Chargé de Communication', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Comptable', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Contrôleur Budgétaire', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Responsable Urbanisme', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Inspecteur Techniques', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Chef de Projet', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Assistant de Direction', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Agent de Maintenance', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Responsable des Services Sociaux', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Chargé d’Accueil et Relations Usagers', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Juriste / Conseiller juridique', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Chargé de Protocole', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Responsable des Affaires Culturelles', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Responsable Jeunesse et Sport', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Responsable Santé et Services aux Personnes', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Chef Financier', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Responsable des Relations Extérieures et Coopération', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Responsable Communication Digitale', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Assistant Comptable', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('fonctions')->insert($fonctions);
    }
}
