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
        Schema::create('billing_devis', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->foreignId('client_id')->constrained('billing_clients')->restrictOnDelete();
            $table->string('chantier_adresse')->nullable();
            $table->string('chantier_code_postal', 5)->nullable();
            $table->string('chantier_ville')->nullable();
            $table->date('date');
            $table->date('valide_jusqu_au');
            $table->string('regime_tva');
            // Points de base : 3000 = 30 %
            $table->unsignedInteger('acompte_pourcentage');
            $table->string('statut');
            $table->text('notes_internes')->nullable();
            $table->bigInteger('total_ht_centimes');
            $table->bigInteger('total_tva_centimes');
            $table->bigInteger('total_ttc_centimes');
            $table->timestamp('envoye_le')->nullable();
            $table->unsignedBigInteger('quote_request_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billing_devis');
    }
};
