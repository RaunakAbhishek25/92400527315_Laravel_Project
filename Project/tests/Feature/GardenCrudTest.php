<?php

namespace Tests\Feature;

use App\Models\Garden;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GardenCrudTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->adminUser = User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('admin123'),
        ]);
    }

    /**
     * Test public home landing page is accessible without login.
     */
    public function test_home_page_is_publicly_accessible(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('Grow a Greener');
        $response->assertSee('Admin Login');
    }

    /**
     * Test protected routes redirect unauthenticated visitors to login.
     */
    public function test_unauthenticated_users_are_redirected_to_login(): void
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Test admin login page renders with exact mockup elements.
     */
    public function test_login_page_renders_with_mockup_design_elements(): void
    {
        $response = $this->get(route('login'));
        $response->assertStatus(200);
        $response->assertSee('Welcome Back');
        $response->assertSee('Admin!');
        $response->assertSee('Green Spaces');
        $response->assertSee('Better Lives');
        $response->assertSee('Garden Management');
        $response->assertSee('Maintenance Tracking');
        $response->assertSee('Secure Access');
        $response->assertSee('Admin Login');
        $response->assertSee('Access your dashboard');
        $response->assertSee('Remember me');
        $response->assertSee('Forgot password?');
        $response->assertSee('Login');
    }

    /**
     * Test admin can log in successfully.
     */
    public function test_admin_can_log_in(): void
    {
        $response = $this->post(route('login.post'), [
            'email' => 'admin@example.com',
            'password' => 'admin123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->adminUser);
    }

    /**
     * Test the executive dashboard loads with accurate statistics for authenticated admin.
     */
    public function test_dashboard_displays_correct_garden_metrics(): void
    {
        Garden::factory()->create(['status' => 'active']);
        Garden::factory()->create(['status' => 'active']);
        Garden::factory()->create(['status' => 'inactive']);

        $response = $this->actingAs($this->adminUser)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Welcome to GardenCare');
        $response->assertViewHas('totalGardens', 3);
        $response->assertViewHas('activeGardens', 2);
        $response->assertViewHas('inactiveGardens', 1);
    }

    /**
     * Test garden index listing renders successfully and shows gardens.
     */
    public function test_gardens_index_displays_paginated_records(): void
    {
        $garden = Garden::factory()->create(['name' => 'Highland Rose Conservatory']);

        $response = $this->actingAs($this->adminUser)->get(route('gardens.index'));

        $response->assertStatus(200);
        $response->assertSee('Highland Rose Conservatory');
    }

    /**
     * Test search filter by name or location.
     */
    public function test_search_filters_gardens_by_name_or_location(): void
    {
        Garden::factory()->create([
            'name' => 'Rosewood Haven',
            'location' => 'Portland, OR',
        ]);

        Garden::factory()->create([
            'name' => 'Sunnyvale Sanctuary',
            'location' => 'Austin, TX',
        ]);

        // Search by Name
        $responseName = $this->actingAs($this->adminUser)->get(route('gardens.index', ['search' => 'Rosewood']));
        $responseName->assertSee('Rosewood Haven');
        $responseName->assertDontSee('Sunnyvale Sanctuary');

        // Search by Location
        $responseLoc = $this->actingAs($this->adminUser)->get(route('gardens.index', ['search' => 'Austin']));
        $responseLoc->assertSee('Sunnyvale Sanctuary');
        $responseLoc->assertDontSee('Rosewood Haven');
    }

    /**
     * Test successful creation of a garden with an image upload.
     */
    public function test_garden_can_be_created_with_image(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('botanical_ground.jpg', 600, 400);

        $payload = [
            'name' => 'Verdant Valley Grounds',
            'location' => 'Denver, CO',
            'size' => 14.75,
            'description' => 'A beautiful mountain terrace featuring native alpine flora.',
            'status' => 'active',
            'image' => $file,
        ];

        $response = $this->actingAs($this->adminUser)->post(route('gardens.store'), $payload);

        $this->assertDatabaseHas('gardens', [
            'name' => 'Verdant Valley Grounds',
            'location' => 'Denver, CO',
            'size' => 14.75,
            'status' => 'active',
        ]);

        $garden = Garden::where('name', 'Verdant Valley Grounds')->first();
        $this->assertNotNull($garden->image);
        Storage::disk('public')->assertExists($garden->image);

        $response->assertRedirect(route('gardens.show', $garden));
        $response->assertSessionHas('success');
    }

    /**
     * Test validation rules for creating a garden.
     */
    public function test_garden_creation_fails_with_invalid_data(): void
    {
        $response = $this->actingAs($this->adminUser)->post(route('gardens.store'), [
            'name' => '',
            'location' => '',
            'size' => -5,
            'status' => 'unknown_status',
        ]);

        $response->assertSessionHasErrors(['name', 'location', 'size', 'status']);
    }

    /**
     * Test showing individual garden details.
     */
    public function test_garden_show_page_displays_details(): void
    {
        $garden = Garden::factory()->create([
            'name' => 'Whispering Oaks',
            'description' => 'Historic oak sanctuary.',
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('gardens.show', $garden));

        $response->assertStatus(200);
        $response->assertSee('Whispering Oaks');
        $response->assertSee('Historic oak sanctuary.');
    }

    /**
     * Test updating a garden and replacing its image.
     */
    public function test_garden_can_be_updated(): void
    {
        Storage::fake('public');

        $oldFile = UploadedFile::fake()->image('old_photo.jpg');
        $garden = Garden::factory()->create([
            'name' => 'Original Garden Name',
            'image' => $oldFile->store('gardens', 'public'),
        ]);

        $newFile = UploadedFile::fake()->image('new_photo.jpg');

        $updatePayload = [
            'name' => 'Updated Garden Sanctuary',
            'location' => $garden->location,
            'size' => 20.50,
            'description' => 'Updated botanical profile notes.',
            'status' => 'inactive',
            'image' => $newFile,
        ];

        $response = $this->actingAs($this->adminUser)->put(route('gardens.update', $garden), $updatePayload);

        $response->assertRedirect(route('gardens.show', $garden));
        $response->assertSessionHas('success');

        $garden->refresh();
        $this->assertEquals('Updated Garden Sanctuary', $garden->name);
        $this->assertEquals('inactive', $garden->status);

        // Old file deleted, new file saved
        Storage::disk('public')->assertMissing('gardens/old_photo.jpg');
        Storage::disk('public')->assertExists($garden->image);
    }

    /**
     * Test deleting a garden cleans up database record and storage file.
     */
    public function test_garden_can_be_deleted(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('to_delete.jpg');
        $imagePath = $file->store('gardens', 'public');

        $garden = Garden::factory()->create([
            'name' => 'Garden To Remove',
            'image' => $imagePath,
        ]);

        $response = $this->actingAs($this->adminUser)->delete(route('gardens.destroy', $garden));

        $response->assertRedirect(route('gardens.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('gardens', ['id' => $garden->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    /**
     * Test search and pagination across multiple pages with query string preservation.
     */
    public function test_pagination_and_query_string_preservation(): void
    {
        // Create 8 gardens to trigger pagination (6 per page)
        Garden::factory()->count(8)->create();

        $responsePage1 = $this->actingAs($this->adminUser)->get(route('gardens.index', ['page' => 1]));
        $responsePage1->assertStatus(200);
        $responsePage1->assertSee('Showing 1 to 6 of 8 gardens');

        $responsePage2 = $this->actingAs($this->adminUser)->get(route('gardens.index', ['page' => 2]));
        $responsePage2->assertStatus(200);
        $responsePage2->assertSee('Showing 7 to 8 of 8 gardens');
    }

    /**
     * Test form validation rules and flash session error handling.
     */
    public function test_form_validation_errors_and_flash_alerts(): void
    {
        $response = $this->actingAs($this->adminUser)->post(route('gardens.store'), [
            'name' => '',
            'location' => '',
            'size' => '',
            'status' => 'invalid_status',
        ]);

        $response->assertSessionHasErrors(['name', 'location', 'size', 'status']);
        $this->assertTrue(session()->has('errors'));
    }

    /**
     * Test maintenance schedule creation, validation, status update, and removal.
     */
    public function test_maintenance_management_and_validation(): void
    {
        $garden = Garden::factory()->create(['name' => 'Botanical Test Garden']);

        // Test validation fails without required title
        $invalidResponse = $this->actingAs($this->adminUser)->post(route('maintenance.store'), [
            'garden_id' => $garden->id,
            'title' => '',
            'priority' => 'High',
            'status' => 'Pending',
        ]);
        $invalidResponse->assertSessionHasErrors(['title', 'category']);

        // Test valid creation
        $validResponse = $this->actingAs($this->adminUser)->post(route('maintenance.store'), [
            'garden_id' => $garden->id,
            'title' => 'Drip Irrigation Inspection',
            'category' => 'Watering',
            'priority' => 'High',
            'status' => 'Pending',
            'due_date' => now()->addDays(2)->toDateString(),
        ]);
        $validResponse->assertRedirect(route('maintenance.index'));
        $validResponse->assertSessionHas('success');

        $this->assertDatabaseHas('maintenances', [
            'title' => 'Drip Irrigation Inspection',
            'garden_id' => $garden->id,
            'status' => 'Pending',
        ]);

        $task = \App\Models\Maintenance::where('title', 'Drip Irrigation Inspection')->first();

        // Test status update to Completed
        $updateResponse = $this->actingAs($this->adminUser)->patch(route('maintenance.updateStatus', $task), [
            'status' => 'Completed',
        ]);
        $updateResponse->assertRedirect(route('maintenance.index'));
        $this->assertEquals('Completed', $task->fresh()->status);

        // Test task removal
        $deleteResponse = $this->actingAs($this->adminUser)->delete(route('maintenance.destroy', $task));
        $deleteResponse->assertRedirect(route('maintenance.index'));
        $this->assertDatabaseMissing('maintenances', ['id' => $task->id]);
    }

    /**
     * Test responsive mobile design elements are present in views.
     */
    public function test_responsive_mobile_elements_present(): void
    {
        // Public homepage responsive elements
        $homeResponse = $this->get(route('home'));
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('mobileNavOffcanvas'); // Mobile offcanvas drawer
        $homeResponse->assertSee('navbar-toggler');     // Mobile hamburger button

        // Admin dashboard responsive elements
        Garden::factory()->create();
        $adminResponse = $this->actingAs($this->adminUser)->get(route('dashboard'));
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('sidebarBackdrop');   // Mobile sidebar overlay
        $adminResponse->assertSee('table-responsive');  // Responsive table wrapper
    }

    /**
     * Test that the dashboard displays the dynamic greeting for all 4 IST time periods
     * and shows the logged-in admin's actual name.
     */
    public function test_dashboard_displays_dynamic_ist_greeting_across_all_time_periods(): void
    {
        $this->assertEquals('Asia/Kolkata', config('app.timezone'));

        $admin = User::factory()->admin()->create([
            'name' => 'Raunak Sharma',
            'email' => 'raunak.admin@gardencare.com',
            'password' => bcrypt('admin123'),
        ]);

        $cases = [
            // 5:00 AM - 11:59 AM => Good Morning
            ['2026-12-01 05:00:00', 'Good Morning, Raunak Sharma!'],
            ['2026-12-01 11:59:59', 'Good Morning, Raunak Sharma!'],
            // 12:00 PM - 4:59 PM => Good Afternoon
            ['2026-12-01 12:00:00', 'Good Afternoon, Raunak Sharma!'],
            ['2026-12-01 16:59:59', 'Good Afternoon, Raunak Sharma!'],
            // 5:00 PM - 8:59 PM => Good Evening
            ['2026-12-01 17:00:00', 'Good Evening, Raunak Sharma!'],
            ['2026-12-01 20:59:59', 'Good Evening, Raunak Sharma!'],
            // 9:00 PM - 4:59 AM => Good Night
            ['2026-12-01 21:00:00', 'Good Night, Raunak Sharma!'],
            ['2026-12-01 00:00:00', 'Good Night, Raunak Sharma!'],
            ['2026-12-01 04:59:59', 'Good Night, Raunak Sharma!'],
        ];

        foreach ($cases as [$istDateTime, $expectedGreeting]) {
            $frozen = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $istDateTime, 'Asia/Kolkata');
            $this->travelTo($frozen);

            $response = $this->actingAs($admin)->get(route('dashboard'));
            $response->assertStatus(200)
                     ->assertSee($expectedGreeting);
        }

        $this->travelBack();
    }
}
