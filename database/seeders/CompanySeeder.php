<?php

namespace Database\Seeders;

use App\Models\Configuration\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Seed mobile companies/brands.
     */
    public function run(): void
    {
        $companies = [
            'Apple',
            'Samsung',
            'Xiaomi',
            'Vivo',
            'Oppo',
            'Realme',
            'Infinix',
            'Tecno',
            'OnePlus',
            'Google',
        ];

        foreach ($companies as $name) {
            Company::firstOrCreate(
                ['company_name' => $name],
                ['status' => true],
            );
        }
    }
}
