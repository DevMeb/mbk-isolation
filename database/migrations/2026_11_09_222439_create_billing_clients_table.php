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
        Schema::create('billing_clients', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('adresse')->nullable();
            $table->string('code_postal', 5)->nullable();
            $table->string('ville')->nullable();
            $table->string('siren', 9)->nullable();
            // N° de TVA intracommunautaire : obligatoire sur une facture en autoliquidation
            $table->string('tva_intracom', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('telephone', 30)->nullable();
            // Donneur d'ordre en sous-traitance : autoliquidation proposée par défaut sur ses devis
            $table->boolean('sous_traitance')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billing_clients');
    }
};
