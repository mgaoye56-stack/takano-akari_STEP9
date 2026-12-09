<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 会社データを登録
        Company::insert([
            ['company_name' => '株式会社サンプルA'],
            ['company_name' => '株式会社サンプルB'],
            ['company_name' => '株式会社サンプルC'],
            ['company_name' => '株式会社サンプルD'],
            ['company_name' => '株式会社サンプルE'],
        ]);
    }
}