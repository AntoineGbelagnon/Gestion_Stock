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

        Schema::rename('sales', 'ventes');

        DB::statement("ALTER TABLE ventes CHANGE user_id utilisateur_id BIGINT UNSIGNED NOT NULL");
        DB::statement("ALTER TABLE ventes CHANGE customer_id client_id BIGINT UNSIGNED NULL");
        DB::statement("ALTER TABLE ventes CHANGE subtotal sous_total DECIMAL(10,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE ventes CHANGE discount remise DECIMAL(10,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE ventes CHANGE tax taxe DECIMAL(10,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE ventes CHANGE amount_paid montant_paye DECIMAL(10,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE ventes CHANGE change_due monnaie_rendue DECIMAL(10,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE ventes CHANGE payment_method mode_paiement ENUM('cash','card','transfer','mobile') NOT NULL DEFAULT 'cash'");
        DB::statement("ALTER TABLE ventes CHANGE status statut ENUM('pending','completed','cancelled','refunded') NOT NULL DEFAULT 'completed'");
        DB::statement("ALTER TABLE ventes CHANGE created_at cree_le TIMESTAMP NULL");
        DB::statement("ALTER TABLE ventes CHANGE updated_at modifie_le TIMESTAMP NULL");

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::rename('ventes', 'sales');

        DB::statement("ALTER TABLE sales CHANGE utilisateur_id user_id BIGINT UNSIGNED NOT NULL");
        DB::statement("ALTER TABLE sales CHANGE client_id customer_id BIGINT UNSIGNED NULL");
        DB::statement("ALTER TABLE sales CHANGE sous_total subtotal DECIMAL(10,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE sales CHANGE remise discount DECIMAL(10,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE sales CHANGE taxe tax DECIMAL(10,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE sales CHANGE montant_paye amount_paid DECIMAL(10,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE sales CHANGE monnaie_rendue change_due DECIMAL(10,2) NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE sales CHANGE mode_paiement payment_method ENUM('cash','card','transfer','mobile') NOT NULL DEFAULT 'cash'");
        DB::statement("ALTER TABLE sales CHANGE statut status ENUM('pending','completed','cancelled','refunded') NOT NULL DEFAULT 'completed'");
        DB::statement("ALTER TABLE sales CHANGE cree_le created_at TIMESTAMP NULL");
        DB::statement("ALTER TABLE sales CHANGE modifie_le updated_at TIMESTAMP NULL");

        Schema::enableForeignKeyConstraints();
    }
};