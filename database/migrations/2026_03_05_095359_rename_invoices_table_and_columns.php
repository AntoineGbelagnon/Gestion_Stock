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

        Schema::rename('invoices', 'factures');

        DB::statement("ALTER TABLE factures CHANGE number numero VARCHAR(255) UNIQUE NOT NULL");
        DB::statement("ALTER TABLE factures CHANGE sale_id vente_id BIGINT UNSIGNED NULL");
        DB::statement("ALTER TABLE factures CHANGE customer_id client_id BIGINT UNSIGNED NULL");
        DB::statement("ALTER TABLE factures CHANGE issue_date date_emission DATE NOT NULL");
        DB::statement("ALTER TABLE factures CHANGE due_date date_echeance DATE NULL");
        DB::statement("ALTER TABLE factures CHANGE status statut ENUM('draft','sent','paid','overdue','cancelled') NOT NULL DEFAULT 'draft'");
        DB::statement("ALTER TABLE factures CHANGE created_at cree_le TIMESTAMP NULL");
        DB::statement("ALTER TABLE factures CHANGE updated_at modifie_le TIMESTAMP NULL");

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::rename('factures', 'invoices');

        DB::statement("ALTER TABLE invoices CHANGE numero number VARCHAR(255) UNIQUE NOT NULL");
        DB::statement("ALTER TABLE invoices CHANGE vente_id sale_id BIGINT UNSIGNED NULL");
        DB::statement("ALTER TABLE invoices CHANGE client_id customer_id BIGINT UNSIGNED NULL");
        DB::statement("ALTER TABLE invoices CHANGE date_emission issue_date DATE NOT NULL");
        DB::statement("ALTER TABLE invoices CHANGE date_echeance due_date DATE NULL");
        DB::statement("ALTER TABLE invoices CHANGE statut status ENUM('draft','sent','paid','overdue','cancelled') NOT NULL DEFAULT 'draft'");
        DB::statement("ALTER TABLE invoices CHANGE cree_le created_at TIMESTAMP NULL");
        DB::statement("ALTER TABLE invoices CHANGE modifie_le updated_at TIMESTAMP NULL");

        Schema::enableForeignKeyConstraints();
    }
};