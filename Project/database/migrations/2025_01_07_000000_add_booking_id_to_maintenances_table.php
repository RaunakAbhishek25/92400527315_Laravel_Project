<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Link scheduled maintenance tasks optionally back to customer service bookings.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('maintenances', 'booking_id')) {
            Schema::table('maintenances', function (Blueprint $table) {
                $table->foreignId('booking_id')
                    ->nullable()
                    ->after('garden_id')
                    ->constrained('bookings')
                    ->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('maintenances', 'booking_id')) {
            Schema::table('maintenances', function (Blueprint $table) {
                $table->dropForeign(['booking_id']);
                $table->dropColumn('booking_id');
            });
        }
    }
};
