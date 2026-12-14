<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('historique_renouvellements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('abonnement_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->date('date_renouvellement');
            $table->date('ancienne_date_fin');
            $table->date('nouvelle_date_fin');
            $table->decimal('montant', 10, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historique_renouvellements');
    }
};