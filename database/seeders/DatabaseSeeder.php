<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Créer les rôles et permissions
        $this->call(RolesAndPermissionsSeeder::class);

        // 2. Créer un admin par défaut
        $this->call(AdminUserSeeder::class);

        // 3. Données de test (optionnel)
        // $this->call(DemoDataSeeder::class);
    }
}
