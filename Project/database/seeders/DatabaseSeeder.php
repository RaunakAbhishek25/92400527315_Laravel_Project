<?php

namespace Database\Seeders;

use App\Models\Garden;
use App\Models\Maintenance;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database safely without hardcoded passwords.
     * Set ADMIN_SEED_EMAIL & ADMIN_SEED_PASSWORD (and optionally STAFF_SEED_PASSWORD)
     * in .env before running db:seed, or use `php artisan gardencare:create-admin`.
     */
    public function run(): void
    {
        // 1. Seed Administrator Account only if configured in environment (no hardcoded password)
        $adminEmail = env('ADMIN_SEED_EMAIL');
        $adminPassword = env('ADMIN_SEED_PASSWORD');

        if (!empty($adminEmail) && !empty($adminPassword)) {
            $admin = User::firstOrNew(['email' => strtolower(trim($adminEmail))]);
            $admin->name = env('ADMIN_SEED_NAME', 'System Administrator');
            $admin->password = Hash::make($adminPassword);
            $admin->role = User::ROLE_ADMIN;
            $admin->email_verified_at = $admin->email_verified_at ?? now();
            $admin->save();
        } elseif ($this->command) {
            $this->command->warn('Skipped admin user seed: set ADMIN_SEED_EMAIL and ADMIN_SEED_PASSWORD in .env or run `php artisan gardencare:create-admin`.');
        }

        // 2. Seed Gardens
        $this->call([
            GardenSeeder::class,
        ]);

        // 3. Seed Realistic Maintenance Tasks linked to seeded gardens
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        Maintenance::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $gardens = Garden::all();
        if ($gardens->isNotEmpty()) {
            $garden1 = $gardens->first();
            $garden2 = $gardens->skip(1)->first() ?? $garden1;
            $garden3 = $gardens->skip(2)->first() ?? $garden1;
            $garden4 = $gardens->skip(3)->first() ?? $garden1;

            $activeTasks = [
                ['garden_id' => $garden1->id, 'title' => 'Automated Drip Irrigation & Pressure Check', 'category' => 'Watering', 'due_date' => now()->addDay(), 'priority' => 'High', 'status' => 'In Progress', 'notes' => 'Inspect pump filters and drip nozzle pressure across all perennial beds.'],
                ['garden_id' => $garden2->id, 'title' => 'Perennial Rose Bush Pruning & Deadheading', 'category' => 'Pruning', 'due_date' => now()->addDays(3), 'priority' => 'Medium', 'status' => 'Pending', 'notes' => 'Trim overgrown branches and clear old blossoms to promote autumnal bloom.'],
                ['garden_id' => $garden1->id, 'title' => 'Organic Seaweed Nitrogen Fertilization', 'category' => 'Fertilizing', 'due_date' => now()->addDays(5), 'priority' => 'Medium', 'status' => 'In Progress', 'notes' => 'Apply liquid organic nutrient foliar spray after sunset.'],
                ['garden_id' => $garden3->id, 'title' => 'Soil pH & Moisture Sensor Calibration', 'category' => 'Testing', 'due_date' => now()->addDays(2), 'priority' => 'High', 'status' => 'Pending', 'notes' => 'Check telemetry data on zones 3 and 4.'],
                ['garden_id' => $garden4->id, 'title' => 'Subtropical Cycad Aphid Treatment', 'category' => 'Pest Control', 'due_date' => now()->addDays(4), 'priority' => 'Medium', 'status' => 'In Progress', 'notes' => 'Neem oil gentle application.'],
                ['garden_id' => $garden2->id, 'title' => 'Zen Gravel Raking & Boundary Edging', 'category' => 'Cleaning', 'due_date' => now()->addDays(6), 'priority' => 'Low', 'status' => 'Pending', 'notes' => 'Reset gravel ripples.'],
            ];

            foreach ($activeTasks as $task) {
                Maintenance::create($task);
            }

            // 19 Completed Tasks
            for ($i = 1; $i <= 19; $i++) {
                $targetGarden = $gardens->get($i % $gardens->count());
                Maintenance::create([
                    'garden_id' => $targetGarden->id,
                    'title'     => 'Seasonal Garden Service Checklist #' . $i,
                    'category'  => ['Pruning', 'Watering', 'Fertilizing', 'Cleaning', 'Planting'][$i % 5],
                    'due_date'  => now()->subDays(25 - $i),
                    'priority'  => ['Low', 'Medium', 'High'][$i % 3],
                    'status'    => 'Completed',
                    'notes'     => 'Regular maintenance completed according to botanical standards.',
                ]);
            }
        }
    }
}
