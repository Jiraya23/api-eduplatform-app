<?php

namespace Database\Seeders;

use App\Models\BaseEntity;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Idempotent — ne recrée pas si déjà existant
        if (User::where('email', 'admin@eduplatform.com')->exists()) {
            $this->command->warn('Admin déjà existant, ignoré.');
            return;
        }

        // Créer le base_entity pour l'admin
        $baseEntity = BaseEntity::create([
            'entity_type' => 'user',
            'is_active'   => true,
        ]);

        // Créer l'admin
        $admin = User::create([
            'base_entity_id'     => $baseEntity->id,
            'first_name'         => 'Admin',
            'last_name'          => 'System',
            'email'              => 'admin@eduplatform.com',
            'password'           => Hash::make('admin123'),
            'email_verified_at'  => now(),
        ]);

        $admin->assignRole('super_admin');

        $this->command->info('Admin créé : admin@eduplatform.com / admin123');
        $this->command->warn('⚠️  Changez le mot de passe en production !');
    }
}
