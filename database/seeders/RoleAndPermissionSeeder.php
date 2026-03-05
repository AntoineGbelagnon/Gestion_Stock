<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer les rôles
        $admin = Role::create([
            'name' => 'Administrateur',
            'slug' => 'admin',
            'description' => 'Accès complet à l\'application'
        ]);

        $manager = Role::create([
            'name' => 'Gestionnaire',
            'slug' => 'manager',
            'description' => 'Gestion des produits, fournisseurs et rapports'
        ]);

        $cashier = Role::create([
            'name' => 'Caissier',
            'slug' => 'cashier',
            'description' => 'Accès aux ventes et facturation uniquement'
        ]);

        // Créer les permissions
        $permissions = [
            // Gestion des produits
            ['name' => 'Voir les produits', 'slug' => 'view_products'],
            ['name' => 'Créer des produits', 'slug' => 'create_products'],
            ['name' => 'Modifier les produits', 'slug' => 'edit_products'],
            ['name' => 'Supprimer les produits', 'slug' => 'delete_products'],

            // Gestion des fournisseurs
            ['name' => 'Voir les fournisseurs', 'slug' => 'view_suppliers'],
            ['name' => 'Créer des fournisseurs', 'slug' => 'create_suppliers'],
            ['name' => 'Modifier les fournisseurs', 'slug' => 'edit_suppliers'],
            ['name' => 'Supprimer les fournisseurs', 'slug' => 'delete_suppliers'],

            // Approvisionnement
            ['name' => 'Voir les achats', 'slug' => 'view_purchases'],
            ['name' => 'Créer des achats', 'slug' => 'create_purchases'],
            ['name' => 'Modifier les achats', 'slug' => 'edit_purchases'],
            ['name' => 'Supprimer les achats', 'slug' => 'delete_purchases'],

            // Gestion des ventes
            ['name' => 'Voir les ventes', 'slug' => 'view_sales'],
            ['name' => 'Créer des ventes', 'slug' => 'create_sales'],
            ['name' => 'Modifier les ventes', 'slug' => 'edit_sales'],
            ['name' => 'Supprimer les ventes', 'slug' => 'delete_sales'],

            // Facturation
            ['name' => 'Voir les factures', 'slug' => 'view_invoices'],
            ['name' => 'Créer des factures', 'slug' => 'create_invoices'],
            ['name' => 'Modifier les factures', 'slug' => 'edit_invoices'],
            ['name' => 'Supprimer les factures', 'slug' => 'delete_invoices'],

            // Rapports
            ['name' => 'Voir les rapports', 'slug' => 'view_reports'],
            ['name' => 'Exporter les rapports', 'slug' => 'export_reports'],

            // Gestion des utilisateurs
            ['name' => 'Voir les utilisateurs', 'slug' => 'view_users'],
            ['name' => 'Créer des utilisateurs', 'slug' => 'create_users'],
            ['name' => 'Modifier les utilisateurs', 'slug' => 'edit_users'],
            ['name' => 'Supprimer les utilisateurs', 'slug' => 'delete_users'],

            // Paramètres
            ['name' => 'Voir les paramètres', 'slug' => 'view_settings'],
            ['name' => 'Modifier les paramètres', 'slug' => 'edit_settings'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }

        // Assigner les permissions aux rôles
        // Admin: tous les droits
        $admin->permissions()->attach(Permission::all());

        // Manager: gestion des produits, fournisseurs, approvisionnement et rapports
        $manager->permissions()->attach(
            Permission::whereIn('slug', [
                'view_products', 'create_products', 'edit_products', 'delete_products',
                'view_suppliers', 'create_suppliers', 'edit_suppliers', 'delete_suppliers',
                'view_purchases', 'create_purchases', 'edit_purchases', 'delete_purchases',
                'view_reports', 'export_reports',
            ])->pluck('id')
        );

        // Cashier: ventes et facturation uniquement
        $cashier->permissions()->attach(
            Permission::whereIn('slug', [
                'view_sales', 'create_sales',
                'view_invoices', 'create_invoices',
                'view_reports',
            ])->pluck('id')
        );
    }
}

