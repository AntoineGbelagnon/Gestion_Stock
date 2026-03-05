<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Désactiver les clés étrangères le temps du renommage
        Schema::disableForeignKeyConstraints();

        Schema::rename('suppliers', 'fournisseurs');

        DB::statement("ALTER TABLE fournisseurs CHANGE name nom VARCHAR(255) NOT NULL");
        DB::statement("ALTER TABLE fournisseurs CHANGE phone telephone VARCHAR(255) NULL");
        DB::statement("ALTER TABLE fournisseurs CHANGE address adresse VARCHAR(255) NULL");
        DB::statement("ALTER TABLE fournisseurs CHANGE city ville VARCHAR(255) NULL");
        DB::statement("ALTER TABLE fournisseurs CHANGE created_at cree_le TIMESTAMP NULL");
        DB::statement("ALTER TABLE fournisseurs CHANGE updated_at modifie_le TIMESTAMP NULL");

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::rename('fournisseurs', 'suppliers');

        DB::statement("ALTER TABLE suppliers CHANGE nom name VARCHAR(255) NOT NULL");
        DB::statement("ALTER TABLE suppliers CHANGE telephone phone VARCHAR(255) NULL");
        DB::statement("ALTER TABLE suppliers CHANGE adresse address VARCHAR(255) NULL");
        DB::statement("ALTER TABLE suppliers CHANGE ville city VARCHAR(255) NULL");
        DB::statement("ALTER TABLE suppliers CHANGE cree_le created_at TIMESTAMP NULL");
        DB::statement("ALTER TABLE suppliers CHANGE modifie_le updated_at TIMESTAMP NULL");

        Schema::enableForeignKeyConstraints();
    }
};