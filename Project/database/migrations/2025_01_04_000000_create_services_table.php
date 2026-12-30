<?php

use App\Services\GardenServiceCatalog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the 'services' table and seeds the default GardenCare services with INR pricing.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('subtitle')->nullable();
            $table->string('category')->nullable();
            $table->string('icon')->nullable();
            $table->string('icon_color', 30)->nullable();
            $table->string('icon_bg', 30)->nullable();
            $table->string('image')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->string('pricing_estimate')->nullable();
            $table->string('estimated_duration')->nullable();
            $table->string('recommended_frequency')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        foreach (GardenServiceCatalog::all() as $item) {
            DB::table('services')->updateOrInsert(
                ['slug' => $item['slug']],
                [
                    'id' => $item['id'],
                    'name' => $item['name'],
                    'subtitle' => $item['subtitle'] ?? null,
                    'category' => $item['category'] ?? null,
                    'icon' => $item['icon'] ?? null,
                    'icon_color' => $item['icon_color'] ?? null,
                    'icon_bg' => $item['icon_bg'] ?? null,
                    'image' => $item['image'] ?? null,
                    'price' => $item['price'] ?? 499.00,
                    'pricing_estimate' => $item['pricing_estimate'] ?? null,
                    'estimated_duration' => $item['estimated_duration'] ?? null,
                    'recommended_frequency' => $item['recommended_frequency'] ?? null,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
