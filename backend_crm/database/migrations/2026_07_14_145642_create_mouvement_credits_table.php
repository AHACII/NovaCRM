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
        Schema::create('mouvement_credits', function (Blueprint $table) {

            $table->id();

            $table->foreignId('revendeur_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('type');

            $table->decimal('montant',10,2);

            $table->string('description')->nullable();

            $table->date('date_mouvement');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mouvement_credits');
    }
};