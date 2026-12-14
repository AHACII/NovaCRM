<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('abonnements', function (Blueprint $table) {

            $table->id();

            $table->string('reference')->unique();
            $table->string('type');

            $table->date('date_debut');
            $table->date('date_fin');

            $table->decimal('cout', 10, 2);

            $table->decimal('prix', 10, 2);

            $table->string('statut');

            $table->foreignId('client_id')
                ->constrained('clients')
                ->cascadeOnDelete();

            $table->foreignId('revendeur_id')
                ->constrained('revendeurs')
                ->cascadeOnDelete();

            $table->foreignId('fournisseur_id')
                ->constrained('fournisseurs')
                ->cascadeOnDelete();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('abonnements');
    }
};