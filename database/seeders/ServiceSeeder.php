<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            // Direction Générale
            ['nom' => 'Secrétariat Général', 'etage' => 2, 'direction_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Service Dialogue Citoyen', 'etage' => 2, 'direction_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Bureau Central Courrier', 'etage' => 2, 'direction_id' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Ressources Humaines
            ['nom' => 'Ressources Humaines (DRH)', 'etage' => 1, 'direction_id' => 2, 'created_at' => now(), 'updated_at' => now()],

            // Direction Informatique
            ['nom' => 'Service Informatique', 'etage' => 0, 'direction_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Chef de Service Informatique', 'etage' => 2, 'direction_id' => 3, 'created_at' => now(), 'updated_at' => now()],

            // Direction Education et Aide à l’Insertion
            ['nom' => 'Direction Education et Aide à l’Insertion', 'etage' => 3, 'direction_id' => 4, 'created_at' => now(), 'updated_at' => now()],

            // Direction Communication / Média
            ['nom' => 'Service Relations Extérieures et Coopération (SREC)', 'etage' => 3, 'direction_id' => 8, 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Radio Télévision Municipale de Dakar (RTMD)', 'etage' => 7, 'direction_id' => 8, 'created_at' => now(), 'updated_at' => now()],

            // Direction Sports Jeunesse et Vie Associative (DSJA)
            ['nom' => 'Direction Sports Jeunesse et Vie Associative (DSJA)', 'etage' => 4, 'direction_id' => 5, 'created_at' => now(), 'updated_at' => now()],

            // Direction Action Sanitaire et Services aux Personnes (DASS)
            ['nom' => 'Direction Action Sanitaire et Services aux Personnes (DASS)', 'etage' => 5, 'direction_id' => 6, 'created_at' => now(), 'updated_at' => now()],

            // Direction Culture et Tourisme (VDCT)
            ['nom' => 'Direction Culture et Tourisme (VDCT)', 'etage' => 6, 'direction_id' => 7, 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('services')->insert($services);
    }
}
