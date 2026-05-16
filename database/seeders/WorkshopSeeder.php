<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WorkshopSeeder extends Seeder
{
    public function run(): void
    {
        $workshops = [
            [
                'name' => 'Bengkel Pak Slamet',
                'address' => 'Jl. Basuki Rahmat No. 12, Lamongan',
                'lat' => -7.1132,
                'lng' => 112.4173,
                'rating' => 4.9,
                'is_open' => true,
            ],
            [
                'name' => 'Auto Karya Motor',
                'address' => 'Jl. Veteran No. 45, Lamongan',
                'lat' => -7.1187,
                'lng' => 112.4215,
                'rating' => 4.8,
                'is_open' => true,
            ],
            [
                'name' => 'Bengkel Sumber Rejeki',
                'address' => 'Jl. Panglima Sudirman, Lamongan',
                'lat' => -7.1064,
                'lng' => 112.4097,
                'rating' => 4.5,
                'is_open' => false,
            ],
            [
                'name' => 'Bengkel Berkah Teknik',
                'address' => 'Jl. Lamongrejo, Lamongan',
                'lat' => -7.1242,
                'lng' => 112.4291,
                'rating' => 4.7,
                'is_open' => true,
            ],
        ];

        foreach ($workshops as $workshop) {
            DB::table('workshops')->insert([
                'name' => $workshop['name'],
                'address' => $workshop['address'],
                'rating' => $workshop['rating'],
                'is_open' => $workshop['is_open'],
                'geom' => DB::raw("ST_SetSRID(ST_MakePoint({$workshop['lng']}, {$workshop['lat']}), 4326)::geography"),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}