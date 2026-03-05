<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Renommer la table
        Schema::rename('categories', 'categories_fr');

        // Renommer les colonnes en utilisant des instructions SQL brutes pour MariaDB
        DB::statement("ALTER TABLE categories_fr CHANGE name nom VARCHAR(255) NOT NULL");
        DB::statement("ALTER TABLE categories_fr CHANGE slug identifiant VARCHAR(255) UNIQUE NOT NULL");
        // description reste la même
        DB::statement("ALTER TABLE categories_fr CHANGE created_at cree_le TIMESTAMP NULL");
        DB::statement("ALTER TABLE categories_fr CHANGE updated_at modifie_le TIMESTAMP NULL");

        // Renommer la table finale
        Schema::rename('categories_fr', 'categories');
        // Note : si vous voulez vraiment la renommer différemment,
        // remplacez 'categories' ci-dessus par ex. 'rubriques'
    }

    public function down(): void
    {
        Schema::rename('categories', 'categories_fr');

        DB::statement("ALTER TABLE categories_fr CHANGE nom name VARCHAR(255) NOT NULL");
        DB::statement("ALTER TABLE categories_fr CHANGE identifiant slug VARCHAR(255) UNIQUE NOT NULL");
        DB::statement("ALTER TABLE categories_fr CHANGE cree_le created_at TIMESTAMP NULL");
        DB::statement("ALTER TABLE categories_fr CHANGE modifie_le updated_at TIMESTAMP NULL");

        Schema::rename('categories_fr', 'categories');
    }
};