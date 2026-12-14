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
        Schema::create('relance_whats_apps', function (Blueprint $table) {

            $table->id();

            $table->foreignId('client_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('abonnement_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('modele_message_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->dateTime('date_envoi');

            $table->string('statut');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('relance_whats_apps');
    }
};