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
        Schema::table('booking_inspections', function (Blueprint $table) {
            $table->enum('unit_condition', [
                'good',
                'needs_repair',
                'damaged',
            ])->default('good');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('booking_inspections', function (Blueprint $table) {
            $table->dropColumn('unit_condition');
        });
    }
};
