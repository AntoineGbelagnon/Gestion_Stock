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

        Schema::rename('sale_items', 'lignes_vente');

        DB::statement("ALTER TABLE lignes_vente CHANGE sale_id vente_id BIGINT UNSIGNED NOT NULL");
        DB::statement("ALTER TABLE lignes_vente CHANGE product_id produit_id BIGINT UNSIGNED NOT NULL");
        DB::statement("ALTER TABLE lignes_vente CHANGE product_name nom_produit VARCHAR(255) NOT NULL");
        DB::statement("ALTER TABLE lignes_vente CHANGE unit_price prix_unitaire DECIMAL(10,2) NOT NULL");
        DB::statement("ALTER TABLE lignes_vente CHANGE quantity quantite INT NOT NULL");
        DB::statement("ALTER TABLE lignes_vente CHANGE discount remise DECIMAL(10,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE lignes_vente CHANGE created_at cree_le TIMESTAMP NULL");
        DB::statement("ALTER TABLE lignes_vente CHANGE updated_at modifie_le TIMESTAMP NULL");

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::rename('lignes_vente', 'sale_items');

        DB::statement("ALTER TABLE sale_items CHANGE vente_id sale_id BIGINT UNSIGNED NOT NULL");
        DB::statement("ALTER TABLE sale_items CHANGE produit_id product_id BIGINT UNSIGNED NOT NULL");
        DB::statement("ALTER TABLE sale_items CHANGE nom_produit product_name VARCHAR(255) NOT NULL");
        DB::statement("ALTER TABLE sale_items CHANGE prix_unitaire unit_price DECIMAL(10,2) NOT NULL");
        DB::statement("ALTER TABLE sale_items CHANGE quantite quantity INT NOT NULL");
        DB::statement("ALTER TABLE sale_items CHANGE remise discount DECIMAL(10,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE sale_items CHANGE cree_le created_at TIMESTAMP NULL");
        DB::statement("ALTER TABLE sale_items CHANGE modifie_le updated_at TIMESTAMP NULL");

        Schema::enableForeignKeyConstraints();
    }
};