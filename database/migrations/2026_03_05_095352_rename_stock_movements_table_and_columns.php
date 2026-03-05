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

        Schema::rename('stock_movements', 'mouvements_stock');

        DB::statement("ALTER TABLE mouvements_stock CHANGE product_id produit_id BIGINT UNSIGNED NOT NULL");
        DB::statement("ALTER TABLE mouvements_stock CHANGE user_id utilisateur_id BIGINT UNSIGNED NOT NULL");
        DB::statement("ALTER TABLE mouvements_stock CHANGE quantity quantite INT NOT NULL");
        DB::statement("ALTER TABLE mouvements_stock CHANGE stock_before stock_avant INT NOT NULL");
        DB::statement("ALTER TABLE mouvements_stock CHANGE stock_after stock_apres INT NOT NULL");
        DB::statement("ALTER TABLE mouvements_stock CHANGE reason motif VARCHAR(255) NULL");
        DB::statement("ALTER TABLE mouvements_stock CHANGE unit_price prix_unitaire DECIMAL(10,2) NULL");
        DB::statement("ALTER TABLE mouvements_stock CHANGE created_at cree_le TIMESTAMP NULL");
        DB::statement("ALTER TABLE mouvements_stock CHANGE updated_at modifie_le TIMESTAMP NULL");

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::rename('mouvements_stock', 'stock_movements');

        DB::statement("ALTER TABLE stock_movements CHANGE produit_id product_id BIGINT UNSIGNED NOT NULL");
        DB::statement("ALTER TABLE stock_movements CHANGE utilisateur_id user_id BIGINT UNSIGNED NOT NULL");
        DB::statement("ALTER TABLE stock_movements CHANGE quantite quantity INT NOT NULL");
        DB::statement("ALTER TABLE stock_movements CHANGE stock_avant stock_before INT NOT NULL");
        DB::statement("ALTER TABLE stock_movements CHANGE stock_apres stock_after INT NOT NULL");
        DB::statement("ALTER TABLE stock_movements CHANGE motif reason VARCHAR(255) NULL");
        DB::statement("ALTER TABLE stock_movements CHANGE prix_unitaire unit_price DECIMAL(10,2) NULL");
        DB::statement("ALTER TABLE stock_movements CHANGE cree_le created_at TIMESTAMP NULL");
        DB::statement("ALTER TABLE stock_movements CHANGE modifie_le updated_at TIMESTAMP NULL");

        Schema::enableForeignKeyConstraints();
    }
};