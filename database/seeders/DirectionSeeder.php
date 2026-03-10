<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DirectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $directions = [
            ['id' => 1, 'nom' => 'Direction Générale', 'description' => 'Supervision et pilotage de l’administration', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'nom' => 'Ressources Humaines (DRH)', 'description' => 'Gestion du personnel, paie, formation', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'nom' => 'Direction Informatique', 'description' => 'Gestion du SI, réseau et maintenance', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'nom' => 'Direction Education et Aide à l’Insertion', 'description' => 'Programmes éducatifs et insertion', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'nom' => 'Direction Sports Jeunesse et Vie Associative (DSJA)', 'description' => 'Organisation activités sportives et associations', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6, 'nom' => 'Direction Action Sanitaire et Services aux Personnes (DASS)', 'description' => 'Santé publique et services sociaux', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7, 'nom' => 'Direction Culture et Tourisme (VDCT)', 'description' => 'Activités culturelles et tourisme', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 8, 'nom' => 'Direction Communication / Média', 'description' => 'Gestion communication externe et média', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('directions')->insert($directions);
    }
}
