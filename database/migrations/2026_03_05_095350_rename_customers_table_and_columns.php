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

        Schema::rename('customers', 'clients');

        DB::statement("ALTER TABLE clients CHANGE name nom VARCHAR(255) NOT NULL");
        DB::statement("ALTER TABLE clients CHANGE phone telephone VARCHAR(255) NULL");
        DB::statement("ALTER TABLE clients CHANGE address adresse VARCHAR(255) NULL");
        DB::statement("ALTER TABLE clients CHANGE created_at cree_le TIMESTAMP NULL");
        DB::statement("ALTER TABLE clients CHANGE updated_at modifie_le TIMESTAMP NULL");

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::rename('clients', 'customers');

        DB::statement("ALTER TABLE customers CHANGE nom name VARCHAR(255) NOT NULL");
        DB::statement("ALTER TABLE customers CHANGE telephone phone VARCHAR(255) NULL");
        DB::statement("ALTER TABLE customers CHANGE adresse address VARCHAR(255) NULL");
        DB::statement("ALTER TABLE customers CHANGE cree_le created_at TIMESTAMP NULL");
        DB::statement("ALTER TABLE customers CHANGE modifie_le updated_at TIMESTAMP NULL");

        Schema::enableForeignKeyConstraints();
    }
};