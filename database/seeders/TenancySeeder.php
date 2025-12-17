<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Tenancy\Domain\Entities\Tenant;

class TenancySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Tenant::firstOrCreate(
            ['slug' => 'demo'],
            [
                'name' => 'Escritório Demo',
                'domain' => 'demo.local',
                'is_active' => true,
                'settings' => [],
            ]
        );
    }
}
