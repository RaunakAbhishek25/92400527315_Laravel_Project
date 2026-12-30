<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingSystemTest extends TestCase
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
     * Test single-service and multi-service bookings across Small (1x), Medium (1.5x), and Large (2x).
     */
    public function test_size_based_pricing_for_single_and_multiple_services(): void
    {
        $plantCare = Service::where('slug', 'plant-care')->firstOrFail();       // Base 499
        $watering = Service::where('slug', 'watering-management')->firstOrFail(); // Base 649
        $lawnCare = Service::where('slug', 'lawn-maintenance')->firstOrFail();    // Base 549

        // 1. Small Garden (1x) - Single Service
        $smallSingleRes = $this->postJson(route('bookings.store'), [
            'service_ids' => [$plantCare->id],
            'customer_name' => 'Small Single Client',
            'phone_number' => '+91 9876543001',
            'preferred_date' => now()->addDays(2)->format('Y-m-d'),
            'garden_size' => 'small',
            'address' => 'Plot 1, Green Street',
        ]);
        $smallSingleRes->assertStatus(201)->assertJson([
            'success' => true,
            'garden_size' => 'small',
            'total_amount' => 499.00,
        ]);

        // 2. Medium Garden (1.5x) - Multiple Services
        // 499*1.5=748.50, 649*1.5=973.50, 549*1.5=823.50 => Total = 2545.50
        $expectedMediumMulti = 748.50 + 973.50 + 823.50;
        $mediumMultiRes = $this->postJson(route('bookings.store'), [
            'service_ids' => [$plantCare->id, $watering->id, $lawnCare->id],
            'customer_name' => 'Medium Multi Client',
            'phone_number' => '+91 9876543002',
            'preferred_date' => now()->addDays(2)->format('Y-m-d'),
            'garden_size' => 'medium',
            'address' => 'Plot 2, Rose Avenue',
            // Tampered browser price should be completely ignored by backend
            'total_amount' => 1.00,
        ]);
        $mediumMultiRes->assertStatus(201)->assertJson([
            'success' => true,
            'garden_size' => 'medium',
            'total_amount' => $expectedMediumMulti,
        ]);

        $mediumBooking = Booking::with('services')->findOrFail($mediumMultiRes->json('booking_id'));
        $this->assertEquals($expectedMediumMulti, (float) $mediumBooking->total_amount);
        $this->assertDatabaseHas('booking_services', [
            'booking_id' => $mediumBooking->id,
            'service_id' => $plantCare->id,
            'price' => 748.50,
            'is_price_on_inspection' => false,
        ]);

        // 3. Large Garden / Estate (2x) - Single & Multiple Services
        // Single: 649*2 = 1298
        $largeSingleRes = $this->postJson(route('bookings.store'), [
            'service_ids' => [$watering->id],
            'customer_name' => 'Large Single Client',
            'phone_number' => '+91 9876543003',
            'preferred_date' => now()->addDays(3)->format('Y-m-d'),
            'garden_size' => 'large',
            'address' => 'Estate 9, Botanical Hills',
        ]);
        $largeSingleRes->assertStatus(201)->assertJson([
            'success' => true,
            'garden_size' => 'large',
            'total_amount' => 1298.00,
        ]);

        // Multi: (499*2) + (549*2) = 998 + 1098 = 2096
        $largeMultiRes = $this->postJson(route('bookings.store'), [
            'service_ids' => [$plantCare->id, $lawnCare->id],
            'customer_name' => 'Large Multi Client',
            'phone_number' => '+91 9876543004',
            'preferred_date' => now()->addDays(3)->format('Y-m-d'),
            'garden_size' => 'large',
            'address' => 'Estate 10, Botanical Hills',
        ]);
        $largeMultiRes->assertStatus(201)->assertJson([
            'success' => true,
            'garden_size' => 'large',
            'total_amount' => 2096.00,
        ]);
    }

    /**
     * Test Commercial / Institutional Property single & multi-service inspection bookings and custom admin quotation.
     */
    public function test_commercial_inspection_booking_and_admin_custom_quotation(): void
    {
        $plantCare = Service::where('slug', 'plant-care')->firstOrFail();
        $cleaning = Service::where('slug', 'garden-cleaning')->firstOrFail();

        // Single service Commercial booking
        $singleComm = $this->postJson(route('bookings.store'), [
            'service_ids' => [$plantCare->id],
            'customer_name' => 'Tech Park Campus',
            'phone_number' => '+91 9811100011',
            'preferred_date' => now()->addDays(4)->format('Y-m-d'),
            'garden_size' => 'commercial',
            'address' => 'Sector 62 Institutional Area',
        ]);
        $singleComm->assertStatus(201)->assertJson([
            'success' => true,
            'is_pending_inspection' => true,
            'formatted_total' => 'Price on Inspection',
            'quotation_status' => Booking::QUOTE_PENDING_INSPECTION,
        ]);

        // Multi-service Commercial booking
        $multiComm = $this->postJson(route('bookings.store'), [
            'service_ids' => [$plantCare->id, $cleaning->id],
            'customer_name' => 'Heritage Hotel Grounds',
            'phone_number' => '+91 9811100022',
            'preferred_date' => now()->addDays(5)->format('Y-m-d'),
            'garden_size' => 'commercial',
            'address' => '100 Palace Road',
        ]);
        $multiComm->assertStatus(201)->assertJson([
            'success' => true,
            'is_pending_inspection' => true,
            'formatted_total' => 'Price on Inspection',
        ]);

        $commBooking = Booking::with('services')->findOrFail($multiComm->json('booking_id'));
        $this->assertTrue($commBooking->isPendingInspection());
        $this->assertDatabaseHas('booking_services', [
            'booking_id' => $commBooking->id,
            'service_id' => $plantCare->id,
            'is_price_on_inspection' => true,
        ]);

        // Admin provides custom quotation and accepts booking
        $quoteRes = $this->actingAs($this->adminUser)
                         ->patchJson(route('bookings.updateQuotation', $commBooking), [
                             'service_prices' => [
                                 $plantCare->id => 3500,
                                 $cleaning->id => 4500,
                             ],
                             'status' => 'Accepted',
                             'admin_notes' => 'Inspected 3-acre campus; custom monthly quote confirmed.',
                         ]);

        $quoteRes->assertStatus(200)->assertJson([
            'success' => true,
            'quotation_status' => Booking::QUOTE_QUOTED,
            'formatted_total' => '₹8,000',
        ]);

        $commBooking->refresh();
        $this->assertEquals(8000.00, (float) $commBooking->total_amount);
        $this->assertEquals('Accepted', $commBooking->status);
        $this->assertFalse($commBooking->isPendingInspection());
        $this->assertDatabaseHas('booking_services', [
            'booking_id' => $commBooking->id,
            'service_id' => $plantCare->id,
            'price' => 3500.00,
            'is_price_on_inspection' => false,
        ]);
    }

    /**
     * Test that admin can configure custom size prices and historical bookings preserve old prices.
     */
    public function test_admin_can_configure_service_pricing_and_historical_bookings_preserve_prices(): void
    {
        $plantCare = Service::where('slug', 'plant-care')->firstOrFail();

        // Submit booking at original Small price (499)
        $bookRes = $this->postJson(route('bookings.store'), [
            'service_ids' => [$plantCare->id],
            'customer_name' => 'Historical Client',
            'phone_number' => '+91 9800001234',
            'preferred_date' => now()->addDays(2)->format('Y-m-d'),
            'garden_size' => 'small',
            'address' => 'Old Garden Road',
        ]);
        $bookRes->assertStatus(201);
        $historicalBooking = Booking::with('services')->findOrFail($bookRes->json('booking_id'));
        $this->assertEquals(499.00, (float) $historicalBooking->total_amount);

        // Admin visits pricing page and updates Plant Care prices for all 4 garden sizes
        $pricingPage = $this->actingAs($this->adminUser)->get(route('pricing.index'));
        $pricingPage->assertStatus(200)->assertSee('Plant Care');

        $updateRes = $this->actingAs($this->adminUser)
                          ->patch(route('pricing.update', $plantCare), [
                              'small_price' => 600,
                              'medium_price' => 900,
                              'large_price' => 1250,
                              'commercial_price' => 2800,
                          ]);
        $updateRes->assertRedirect();

        $plantCare->refresh();
        $this->assertEquals(600.00, (float) $plantCare->getPriceForSize('small'));
        $this->assertEquals(900.00, (float) $plantCare->getPriceForSize('medium'));
        $this->assertEquals(1250.00, (float) $plantCare->getPriceForSize('large'));
        $this->assertEquals(2800.00, (float) $plantCare->getPriceForSize('commercial'));

        // Historical booking MUST still retain ₹499!
        $historicalBooking->refresh();
        $historicalBooking->load('services');
        $this->assertEquals(499.00, (float) $historicalBooking->total_amount);
        $this->assertEquals(499.00, (float) $historicalBooking->services->first()->pivot->price);
    }

    /**
     * Test that legacy single-service booking payloads remain supported.
     */
    public function test_legacy_single_service_booking_request_still_works(): void
    {
        $plantCare = Service::where('slug', 'plant-care')->firstOrFail();

        $payload = [
            'service_name' => 'Plant Care',
            'customer_name' => 'Meera Nair',
            'phone_number' => '+91 9876501122',
            'preferred_date' => now()->addDays(2)->format('Y-m-d'),
            'garden_size' => 'small',
            'address' => '14 Rosewood Villa',
        ];

        $response = $this->postJson(route('bookings.store'), $payload);
        $response->assertStatus(201)->assertJson(['success' => true]);

        $this->assertDatabaseCount('bookings', 1);
        $this->assertDatabaseHas('booking_services', [
            'service_id' => $plantCare->id,
            'price' => $plantCare->getPriceForSize('small'),
        ]);
    }

    /**
     * Test that server-side validation requires valid garden size, at least one service, and required fields.
     */
    public function test_booking_validation_fails_when_fields_services_or_size_invalid(): void
    {
        // Missing everything
        $response = $this->postJson(route('bookings.store'), []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors([
                     'service_ids',
                     'customer_name',
                     'phone_number',
                     'preferred_date',
                     'garden_size',
                     'address',
                 ]);

        // Invalid garden_size and 0 services
        $invalidRes = $this->postJson(route('bookings.store'), [
            'service_ids' => [],
            'customer_name' => 'Rohan Das',
            'phone_number' => '+91 9800011223',
            'preferred_date' => now()->addDays(2)->format('Y-m-d'),
            'garden_size' => 'mega_invalid_size',
            'address' => 'Sector 5, Park Lane',
        ]);

        $invalidRes->assertStatus(422)
                   ->assertJsonValidationErrors(['service_ids', 'garden_size']);

        $this->assertDatabaseCount('bookings', 0);
        $this->assertDatabaseCount('booking_services', 0);
    }

    /**
     * Test that duplicate submissions within 5 minutes are caught and prevented.
     */
    public function test_duplicate_booking_is_prevented(): void
    {
        $watering = Service::where('slug', 'watering-management')->firstOrFail();
        $cleaning = Service::where('slug', 'garden-cleaning')->firstOrFail();

        $payload = [
            'service_ids' => [$watering->id, $cleaning->id],
            'customer_name' => 'Priya Patel',
            'phone_number' => '+91 9123456789',
            'preferred_date' => now()->addDays(3)->format('Y-m-d'),
            'garden_size' => 'large',
            'address' => '78 Lakeview Drive',
        ];

        // First submission succeeds
        $first = $this->postJson(route('bookings.store'), $payload);
        $first->assertStatus(201);
        $this->assertDatabaseCount('bookings', 1);
        $this->assertDatabaseCount('booking_services', 2);

        // Immediate duplicate submission is rejected
        $duplicate = $this->postJson(route('bookings.store'), $payload);
        $duplicate->assertStatus(422)
                  ->assertJson([
                      'success' => false,
                      'duplicate' => true,
                  ]);

        $this->assertDatabaseCount('bookings', 1);
    }

    /**
     * Test that guests cannot access the admin bookings management or pricing pages.
     */
    public function test_guest_cannot_access_bookings_management_or_pricing(): void
    {
        $this->get(route('bookings.index'))->assertRedirect(route('login'));
        $this->get(route('pricing.index'))->assertRedirect(route('login'));
    }

    /**
     * Test that admin panel displays all selected services, garden size, and total amount in ₹.
     */
    public function test_admin_can_view_multi_service_bookings_and_filter(): void
    {
        $pruning = Service::where('slug', 'pruning-and-trimming')->firstOrFail();
        $cleaning = Service::where('slug', 'garden-cleaning')->firstOrFail();
        $total = (float) $pruning->getPriceForSize('medium') + (float) $cleaning->getPriceForSize('medium');

        $booking = Booking::create([
            'service_name' => $pruning->name . ', ' . $cleaning->name,
            'total_amount' => $total,
            'customer_name' => 'Client Multi',
            'phone_number' => '+91 9876500001',
            'preferred_date' => now()->addDays(1)->format('Y-m-d'),
            'garden_size' => 'medium',
            'address' => 'Address 1',
            'status' => 'Pending',
        ]);
        $booking->services()->attach([
            $pruning->id => ['price' => $pruning->getPriceForSize('medium'), 'is_price_on_inspection' => false],
            $cleaning->id => ['price' => $cleaning->getPriceForSize('medium'), 'is_price_on_inspection' => false],
        ]);

        Booking::create([
            'service_name' => 'Lawn Maintenance',
            'total_amount' => 549,
            'customer_name' => 'Client Two',
            'phone_number' => '+91 9876500002',
            'preferred_date' => now()->addDays(2)->format('Y-m-d'),
            'garden_size' => 'small',
            'address' => 'Address 2',
            'status' => 'Completed',
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('bookings.index', ['status' => 'Pending']));

        $response->assertStatus(200)
                 ->assertSee('Client Multi')
                 ->assertSee('Medium Garden (500 - 2,000 sq ft)')
                 ->assertSee('Pruning and Trimming')
                 ->assertSee('Garden Cleaning')
                 ->assertSee('₹' . number_format($total, 0))
                 ->assertDontSee('Client Two');

        // Also check dedicated booking show page
        $showRes = $this->actingAs($this->adminUser)->get(route('bookings.show', $booking));
        $showRes->assertStatus(200)
                ->assertSee('Medium Garden (500 - 2,000 sq ft)')
                ->assertSee('Pruning and Trimming')
                ->assertSee('Garden Cleaning');

        // Test filtering by in_progress
        Booking::create([
            'service_name' => 'Plant Care',
            'total_amount' => 499,
            'customer_name' => 'Client Three InProgress',
            'phone_number' => '+91 9876500003',
            'preferred_date' => now()->addDays(3)->format('Y-m-d'),
            'garden_size' => 'small',
            'address' => 'Address 3',
            'status' => 'in_progress',
        ]);

        $resFilterInProgress = $this->actingAs($this->adminUser)->get(route('bookings.index', ['status' => 'in_progress']));
        $resFilterInProgress->assertStatus(200)
                            ->assertSee('Client Three InProgress')
                            ->assertSee('In Progress')
                            ->assertDontSee('Client Two');
    }

    /**
     * Test that admin can update booking status through the allowed statuses.
     */
    public function test_admin_can_update_booking_status(): void
    {
        $booking = Booking::create([
            'service_name' => 'Garden Cleaning',
            'total_amount' => 599,
            'customer_name' => 'Vikram Roy',
            'phone_number' => '+91 9811122233',
            'preferred_date' => now()->addDays(4)->format('Y-m-d'),
            'garden_size' => 'medium',
            'address' => '55 Heritage Enclave',
            'status' => 'Pending',
        ]);

        $this->actingAs($this->adminUser)
             ->patchJson(route('bookings.updateStatus', $booking), [
                 'status' => 'Accepted',
                 'admin_notes' => 'Confirmed with customer by phone.',
             ])->assertStatus(200);
        $this->assertEquals('Accepted', $booking->fresh()->status);

        $this->actingAs($this->adminUser)
             ->patchJson(route('bookings.updateStatus', $booking), ['status' => 'in_progress'])
             ->assertStatus(200);
        $this->assertEquals('in_progress', $booking->fresh()->status);

        $this->actingAs($this->adminUser)
             ->patchJson(route('bookings.updateStatus', $booking), ['status' => 'Completed'])
             ->assertStatus(200);
        $this->assertEquals('Completed', $booking->fresh()->status);

        $this->actingAs($this->adminUser)
             ->patchJson(route('bookings.updateStatus', $booking), ['status' => 'Rejected'])
             ->assertStatus(200);
        $this->assertEquals('Rejected', $booking->fresh()->status);
    }

    /**
     * Test that admin can delete a booking and its pivot records cascade delete.
     */
    public function test_admin_can_delete_booking(): void
    {
        $seasonal = Service::where('slug', 'seasonal-garden-care')->firstOrFail();

        $booking = Booking::create([
            'service_name' => 'Seasonal Garden Care',
            'total_amount' => $seasonal->price,
            'customer_name' => 'Delete Me',
            'phone_number' => '+91 9999900000',
            'preferred_date' => now()->addDays(5)->format('Y-m-d'),
            'garden_size' => 'small',
            'address' => 'Temporary Lane',
            'status' => 'Pending',
        ]);
        $booking->services()->attach([$seasonal->id => ['price' => $seasonal->price]]);

        $this->assertDatabaseCount('bookings', 1);
        $this->assertDatabaseCount('booking_services', 1);

        $response = $this->actingAs($this->adminUser)
                         ->deleteJson(route('bookings.destroy', $booking));

        $response->assertStatus(200);
        $this->assertDatabaseMissing('bookings', ['id' => $booking->id]);
        $this->assertDatabaseCount('booking_services', 0);
    }

    /**
     * Test that the public service detail page renders all 4 garden size options and dynamic price attributes.
     */
    public function test_service_detail_page_displays_four_garden_sizes_and_dynamic_prices(): void
    {
        $response = $this->get(route('services.show', 'plant-care'));

        $response->assertStatus(200)
                 ->assertSee('Small Garden (&lt; 500 sq ft)', false)
                 ->assertSee('Medium Garden (500 - 2,000 sq ft)')
                 ->assertSee('Large Garden / Estate (&gt; 2,000 sq ft)', false)
                 ->assertSee('Commercial / Institutional Property')
                 ->assertSee('data-price-small="499"', false)
                 ->assertSee('data-price-medium="748.5"', false)
                 ->assertSee('data-price-large="998"', false)
                 ->assertSee('data-price-commercial=""', false);
    }
}
