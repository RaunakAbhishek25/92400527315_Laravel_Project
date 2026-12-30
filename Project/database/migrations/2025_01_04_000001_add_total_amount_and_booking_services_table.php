<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds 'total_amount' to bookings, creates 'booking_services' pivot table,
     * and preserves/backfills existing single-service bookings safely.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('bookings', 'total_amount')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->decimal('total_amount', 10, 2)->default(0)->after('service_name');
            });
        }

        Schema::create('booking_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();
            $table->decimal('price', 10, 2);
            $table->timestamps();

            $table->unique(['booking_id', 'service_id']);
        });

        // Backfill existing single-service bookings into booking_services pivot & update total_amount
        $servicesByName = DB::table('services')->get()->keyBy(function ($svc) {
            return strtolower(trim($svc->name));
        });
        $servicesBySlug = DB::table('services')->get()->keyBy(function ($svc) {
            return strtolower(trim($svc->slug));
        });

        $existingBookings = DB::table('bookings')->get();
        foreach ($existingBookings as $booking) {
            $rawName = strtolower(trim((string) ($booking->service_name ?? '')));
            if ($rawName === '') {
                continue;
            }

            $matched = $servicesByName->get($rawName) ?? $servicesBySlug->get($rawName);
            if ($matched) {
                DB::table('booking_services')->updateOrInsert(
                    [
                        'booking_id' => $booking->id,
                        'service_id' => $matched->id,
                    ],
                    [
                        'price' => $matched->price,
                        'created_at' => $booking->created_at ?? now(),
                        'updated_at' => $booking->updated_at ?? now(),
                    ]
                );

                DB::table('bookings')
                    ->where('id', $booking->id)
                    ->update(['total_amount' => $matched->price]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_services');

        if (Schema::hasColumn('bookings', 'total_amount')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropColumn('total_amount');
            });
        }
    }
};
