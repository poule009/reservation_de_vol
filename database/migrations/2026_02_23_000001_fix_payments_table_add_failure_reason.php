<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Correction : ajouter la colonne failure_reason manquante
     * et changer payment_details de text en json pour cohérence avec le cast Eloquent
     */
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->text('failure_reason')->nullable()->after('payment_details');
        });

        // Changer payment_details de text en json
        Schema::table('payments', function (Blueprint $table) {
            $table->json('payment_details')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('failure_reason');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->text('payment_details')->nullable()->change();
        });
    }
};
