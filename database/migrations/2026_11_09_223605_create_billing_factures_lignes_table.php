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
        Schema::create('billing_factures_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('facture_id')->constrained('billing_factures')->restrictOnDelete();
            $table->unsignedInteger('ordre');
            $table->string('designation');
            $table->text('description')->nullable();
            $table->decimal('quantite', 10, 2);
            $table->string('unite', 20);
            $table->bigInteger('prix_unitaire_centimes');
            $table->bigInteger('total_ht_centimes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billing_factures_lignes');
    }
};
