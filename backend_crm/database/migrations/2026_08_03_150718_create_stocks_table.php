<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
   public function up(): void
{
    Schema::create('stocks', function (Blueprint $table) {

        $table->id();

        $table->foreignId('fournisseur_id')
            ->constrained()
            ->cascadeOnDelete();

        $table->string('type');

        $table->decimal('cout', 10, 2);

        $table->decimal('prix', 10, 2);

        $table->integer('quantite_stock');

        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};
