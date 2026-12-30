<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds configurable 4-tier garden size prices to services and quotation flags to bookings & booking_services.
     * Preserves all existing services, bookings, and historical booking prices.
     */
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            if (!Schema::hasColumn('services', 'small_price')) {
                $table->decimal('small_price', 10, 2)->nullable()->after('price');
            }
            if (!Schema::hasColumn('services', 'medium_price')) {
                $table->decimal('medium_price', 10, 2)->nullable()->after('small_price');
            }
            if (!Schema::hasColumn('services', 'large_price')) {
                $table->decimal('large_price', 10, 2)->nullable()->after('medium_price');
            }
            if (!Schema::hasColumn('services', 'commercial_price')) {
                $table->decimal('commercial_price', 10, 2)->nullable()->after('large_price');
            }
        });

        // Populate size-based pricing on existing services using current price as Small (1x) base price
        $services = DB::table('services')->get();
        foreach ($services as $svc) {
            $base = (float) $svc->price;
            DB::table('services')
                ->where('id', $svc->id)
                ->update([
                    'small_price' => $svc->small_price ?? round($base, 2),
                    'medium_price' => $svc->medium_price ?? round($base * 1.5, 2),
                    'large_price' => $svc->large_price ?? round($base * 2.0, 2),
                    'commercial_price' => $svc->commercial_price,
                ]);
        }

        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'is_custom_quote')) {
                $table->boolean('is_custom_quote')->default(false)->after('total_amount');
            }
            if (!Schema::hasColumn('bookings', 'quotation_status')) {
                $table->string('quotation_status', 40)->default('calculated')->after('is_custom_quote');
            }
        });

        Schema::table('booking_services', function (Blueprint $table) {
            if (!Schema::hasColumn('booking_services', 'is_price_on_inspection')) {
                $table->boolean('is_price_on_inspection')->default(false)->after('price');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('booking_services', function (Blueprint $table) {
            if (Schema::hasColumn('booking_services', 'is_price_on_inspection')) {
                $table->dropColumn('is_price_on_inspection');
            }
        });

        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'quotation_status')) {
                $table->dropColumn('quotation_status');
            }
            if (Schema::hasColumn('bookings', 'is_custom_quote')) {
                $table->dropColumn('is_custom_quote');
            }
        });

        Schema::table('services', function (Blueprint $table) {
            foreach (['commercial_price', 'large_price', 'medium_price', 'small_price'] as $col) {
                if (Schema::hasColumn('services', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
