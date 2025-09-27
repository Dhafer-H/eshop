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
        Schema::table('orders', function (Blueprint $table) {
            // Modifier la colonne payment_method pour n'accepter que 'cod'
            $table->enum('payment_method', ['cod'])->default('cod')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Restaurer la colonne payment_method pour accepter 'cod' et 'paypal'
            $table->enum('payment_method', ['cod', 'paypal'])->default('cod')->change();
        });
    }
};
