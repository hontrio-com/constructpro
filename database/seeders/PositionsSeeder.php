<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Position;

class PositionsSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            ['name' => 'Zidar', 'cor_code' => '711101'],
            ['name' => 'Fierar betonist', 'cor_code' => '711302'],
            ['name' => 'Dulgher', 'cor_code' => '711201'],
            ['name' => 'Electrician', 'cor_code' => '741101'],
            ['name' => 'Instalator', 'cor_code' => '712601'],
            ['name' => 'Zugrav', 'cor_code' => '714401'],
            ['name' => 'Macaragiu', 'cor_code' => '834301'],
            ['name' => 'Sudor', 'cor_code' => '721201'],
            ['name' => 'Tencuitor', 'cor_code' => '711102'],
            ['name' => 'Faianțar', 'cor_code' => '711404'],
            ['name' => 'Inginer Constructor', 'cor_code' => '214201'],
            ['name' => 'Șef de Șantier', 'cor_code' => '123304'],
            ['name' => 'Diriginte de Șantier', 'cor_code' => '214202'],
            ['name' => 'Contabil', 'cor_code' => '331301'],
            ['name' => 'Administrator', 'cor_code' => '121101'],
            ['name' => 'Muncitor Necalificat', 'cor_code' => '931201'],
            ['name' => 'Șofer', 'cor_code' => '832201'],
            ['name' => 'Mecanic Utilaje', 'cor_code' => '723101'],
        ];

        foreach ($positions as $position) {
            Position::firstOrCreate(['name' => $position['name']], $position);
        }
    }
}