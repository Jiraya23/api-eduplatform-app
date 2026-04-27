<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Réinitialiser le cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ============================================================
        // PERMISSIONS
        // ============================================================
        
        // Formations
        Permission::firstOrCreate(['name' => 'view-formations']);
        Permission::firstOrCreate(['name' => 'create-formations']);
        Permission::firstOrCreate(['name' => 'edit-formations']);
        Permission::firstOrCreate(['name' => 'delete-formations']);
        Permission::firstOrCreate(['name' => 'publish-formations']);

        // Catégories
        Permission::firstOrCreate(['name' => 'view-categories']);
        Permission::firstOrCreate(['name' => 'create-categories']);
        Permission::firstOrCreate(['name' => 'edit-categories']);
        Permission::firstOrCreate(['name' => 'delete-categories']);

        // Modules (admin)
        Permission::firstOrCreate(['name' => 'view-modules']);
        Permission::firstOrCreate(['name' => 'create-modules']);
        Permission::firstOrCreate(['name' => 'edit-modules']);
        Permission::firstOrCreate(['name' => 'delete-modules']);

        // Leçons (admin)
        Permission::firstOrCreate(['name' => 'view-lecons']);
        Permission::firstOrCreate(['name' => 'create-lecons']);
        Permission::firstOrCreate(['name' => 'edit-lecons']);
        Permission::firstOrCreate(['name' => 'delete-lecons']);

        // Quiz (admin)
        Permission::firstOrCreate(['name' => 'view-quizzes']);
        Permission::firstOrCreate(['name' => 'create-quizzes']);
        Permission::firstOrCreate(['name' => 'edit-quizzes']);
        Permission::firstOrCreate(['name' => 'delete-quizzes']);

        // Inscriptions (admin)
        Permission::firstOrCreate(['name' => 'view-inscriptions']);
        Permission::firstOrCreate(['name' => 'manage-inscriptions']);

        // Users (super admin)
        Permission::firstOrCreate(['name' => 'view-users']);
        Permission::firstOrCreate(['name' => 'create-users']);
        Permission::firstOrCreate(['name' => 'edit-users']);
        Permission::firstOrCreate(['name' => 'delete-users']);
        Permission::firstOrCreate(['name' => 'manage-roles']);

        // ============================================================
        // RÔLES
        // ============================================================

        // Super Admin (tout pouvoir)
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // Admin (gestion contenu + users)
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->givePermissionTo([
            'view-formations', 'create-formations', 'edit-formations', 'delete-formations', 'publish-formations',
            'view-categories', 'create-categories', 'edit-categories', 'delete-categories',
            'view-modules', 'create-modules', 'edit-modules', 'delete-modules',
            'view-lecons', 'create-lecons', 'edit-lecons', 'delete-lecons',
            'view-quizzes', 'create-quizzes', 'edit-quizzes', 'delete-quizzes',
            'view-inscriptions', 'manage-inscriptions',
            'view-users',
        ]);

        // Formateur (créer/modifier son propre contenu)
        $formateur = Role::firstOrCreate(['name' => 'formateur']);
        $formateur->givePermissionTo([
            'view-formations', 'create-formations', 'edit-formations', 'publish-formations',
            'view-categories',
            'view-modules', 'create-modules', 'edit-modules',
            'view-lecons', 'create-lecons', 'edit-lecons',
            'view-quizzes', 'create-quizzes', 'edit-quizzes',
            'view-inscriptions',
        ]);

        // Apprenant (lecture seule + inscription)
        $apprenant = Role::firstOrCreate(['name' => 'apprenant']);
        $apprenant->givePermissionTo([
            'view-formations',
            'view-categories',
        ]);

        // Visiteur (lecture seule, pas d'inscription)
        $visiteur = Role::firstOrCreate(['name' => 'visiteur']);
        $visiteur->givePermissionTo([
            'view-formations',
            'view-categories',
        ]);

        $this->command->info('Rôles créés : super_admin, admin, formateur, apprenant, visiteur');
        $this->command->info('Permissions créées : ' . Permission::count());
    }
}
