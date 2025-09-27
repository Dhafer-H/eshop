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
        Schema::table('products', function (Blueprint $table) {
            $table->string('model_number')->nullable()->after('condition');
            $table->string('warranty')->nullable()->after('model_number');
            $table->string('power_consumption')->nullable()->after('warranty');
            $table->string('dimensions')->nullable()->after('power_consumption');
            $table->string('weight')->nullable()->after('dimensions');
            $table->string('color')->nullable()->after('weight');
            $table->string('connectivity')->nullable()->after('color');
            $table->text('compatibility')->nullable()->after('connectivity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'model_number',
                'warranty', 
                'power_consumption',
                'dimensions',
                'weight',
                'color',
                'connectivity',
                'compatibility'
            ]);
        });
    }
};
