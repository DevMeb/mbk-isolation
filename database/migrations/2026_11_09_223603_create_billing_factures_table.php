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
        Schema::create('billing_factures', function (Blueprint $table) {
            $table->id();
            // Une facture n'existe qu'émise : numéro légal attribué à la création, jamais modifié
            $table->string('numero')->unique();
            $table->string('type');
            $table->foreignId('devis_id')->nullable()->constrained('billing_devis')->restrictOnDelete();
            $table->foreignId('client_id')->constrained('billing_clients')->restrictOnDelete();
            $table->foreignId('facture_origine_id')->nullable()->constrained('billing_factures')->restrictOnDelete();
            // Identité du client figée à l'émission (la fiche client peut changer ensuite)
            $table->string('client_nom');
            $table->string('client_adresse')->nullable();
            $table->string('client_code_postal', 5)->nullable();
            $table->string('client_ville')->nullable();
            $table->string('client_siren', 9)->nullable();
            $table->string('client_tva', 20)->nullable();
            $table->string('regime_tva');
            $table->date('date_emission');
            $table->date('date_prestation');
            $table->date('echeance');
            $table->string('chantier_adresse')->nullable();
            $table->string('chantier_code_postal', 5);
            $table->string('chantier_ville')->nullable();
            $table->bigInteger('total_ht_centimes');
            $table->bigInteger('total_tva_centimes');
            $table->bigInteger('total_ttc_centimes');
            $table->bigInteger('deductions_centimes')->default(0);
            $table->string('acomptes_deduits')->nullable();
            $table->unsignedInteger('retenue_garantie_pourcentage')->nullable();
            $table->bigInteger('retenue_centimes')->default(0);
            $table->bigInteger('net_a_payer_centimes');
            $table->text('motif')->nullable();
            $table->timestamp('envoye_le')->nullable();
            $table->timestamp('paye_le')->nullable();
            $table->bigInteger('montant_encaisse_centimes')->default(0);
            $table->string('pdf_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billing_factures');
    }
};
