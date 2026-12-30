<?php

namespace Tests\Feature;

use App\Services\GardenServiceCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceDetailsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that homepage contains working links to all 6 services with proper slugs and arrow buttons.
     */
    public function test_homepage_contains_all_service_links_and_arrows(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);

        $services = GardenServiceCatalog::all();
        $this->assertCount(6, $services);

        foreach ($services as $service) {
            $serviceUrl = route('services.show', $service['slug']);
            $response->assertSee($serviceUrl, false);
            $response->assertSee($service['name']);
            $response->assertSee('service-arrow-circle');
        }
    }

    /**
     * Test that each of the 6 service detail pages renders successfully with all required elements.
     */
    public function test_all_six_service_detail_pages_render_successfully(): void
    {
        $services = GardenServiceCatalog::all();

        foreach ($services as $slug => $service) {
            $response = $this->get(route('services.show', $slug));
            $response->assertStatus(200);

            // 1. Service name
            $response->assertSee($service['name']);

            // 2. Service description
            $response->assertSee($service['description']);

            // 3. Benefits list (check first benefit)
            $response->assertSee($service['benefits'][0]);

            // 4. "Book This Service" button
            $response->assertSee('Book This Service');

            // 5. Booking modal trigger & form
            $response->assertSee('bookServiceModal');
            $response->assertSee('sidebarBookingForm');

            // 6. Relevant image path
            $response->assertSee($service['image']);
        }
    }

    /**
     * Test that invalid service slug returns a 404 response.
     */
    public function test_invalid_service_returns_404(): void
    {
        $response = $this->get(route('services.show', 'non-existent-service-slug-xyz'));
        $response->assertStatus(404);
    }

    /**
     * Test GardenServiceCatalog lookup methods.
     */
    public function test_service_catalog_lookup(): void
    {
        $plantCare = GardenServiceCatalog::find('plant-care');
        $this->assertNotNull($plantCare);
        $this->assertEquals('Plant Care', $plantCare['name']);
        $this->assertEquals(1, $plantCare['id']);

        $watering = GardenServiceCatalog::find(2);
        $this->assertNotNull($watering);
        $this->assertEquals('watering-management', $watering['slug']);

        $related = GardenServiceCatalog::getRelated('plant-care', 3);
        $this->assertCount(3, $related);
        $this->assertArrayNotHasKey('plant-care', $related);
    }
}
