<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Entreprise du demandeur (facultative) : devient le nom du client du brouillon de devis
        Schema::table('quote_requests', function (Blueprint $table) {
            $table->string('company')->nullable()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('quote_requests', function (Blueprint $table) {
            $table->dropColumn('company');
        });
    }
};
