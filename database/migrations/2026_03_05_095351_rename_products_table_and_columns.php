<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::rename('products', 'produits');

        DB::statement("ALTER TABLE produits CHANGE name nom VARCHAR(255) NOT NULL");
        DB::statement("ALTER TABLE produits CHANGE category_id categorie_id BIGINT UNSIGNED NULL");
        DB::statement("ALTER TABLE produits CHANGE supplier_id fournisseur_id BIGINT UNSIGNED NULL");
        DB::statement("ALTER TABLE produits CHANGE purchase_price prix_achat DECIMAL(10,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE produits CHANGE sale_price prix_vente DECIMAL(10,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE produits CHANGE stock_quantity quantite_stock INT NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE produits CHANGE stock_min stock_minimum INT NOT NULL DEFAULT 5");
        DB::statement("ALTER TABLE produits CHANGE unit unite VARCHAR(255) NOT NULL DEFAULT 'pcs'");
        DB::statement("ALTER TABLE produits CHANGE is_active est_actif TINYINT(1) NOT NULL DEFAULT 1");
        DB::statement("ALTER TABLE produits CHANGE created_at cree_le TIMESTAMP NULL");
        DB::statement("ALTER TABLE produits CHANGE updated_at modifie_le TIMESTAMP NULL");
        DB::statement("ALTER TABLE produits CHANGE deleted_at supprime_le TIMESTAMP NULL");

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::rename('produits', 'products');

        DB::statement("ALTER TABLE products CHANGE nom name VARCHAR(255) NOT NULL");
        DB::statement("ALTER TABLE products CHANGE categorie_id category_id BIGINT UNSIGNED NULL");
        DB::statement("ALTER TABLE products CHANGE fournisseur_id supplier_id BIGINT UNSIGNED NULL");
        DB::statement("ALTER TABLE products CHANGE prix_achat purchase_price DECIMAL(10,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE products CHANGE prix_vente sale_price DECIMAL(10,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE products CHANGE quantite_stock stock_quantity INT NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE products CHANGE stock_minimum stock_min INT NOT NULL DEFAULT 5");
        DB::statement("ALTER TABLE products CHANGE unite unit VARCHAR(255) NOT NULL DEFAULT 'pcs'");
        DB::statement("ALTER TABLE products CHANGE est_actif is_active TINYINT(1) NOT NULL DEFAULT 1");
        DB::statement("ALTER TABLE products CHANGE cree_le created_at TIMESTAMP NULL");
        DB::statement("ALTER TABLE products CHANGE modifie_le updated_at TIMESTAMP NULL");
        DB::statement("ALTER TABLE products CHANGE supprime_le deleted_at TIMESTAMP NULL");

        Schema::enableForeignKeyConstraints();
    }
};