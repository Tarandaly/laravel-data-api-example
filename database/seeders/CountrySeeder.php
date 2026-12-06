<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            'EG' => 'Egypt',
            'SA' => 'Saudi Arabia',
            'AE' => 'United Arab Emirates',
            'JO' => 'Jordan',
            'KW' => 'Kuwait',
            'QA' => 'Qatar',
            'OM' => 'Oman',
            'IQ' => 'Iraq',
            'LB' => 'Lebanon',
            'MA' => 'Morocco',
        ];

        foreach ($countries as $code => $name) {
            Country::query()->create(['code' => $code, 'name' => $name]);
        }
    }
}
