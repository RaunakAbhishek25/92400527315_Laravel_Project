<?php

namespace Tests\Unit;

use App\Models\Garden;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GardenModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test fillable attributes are correctly assigned.
     */
    public function test_garden_has_correct_fillable_attributes(): void
    {
        $garden = new Garden();

        $this->assertEquals([
            'name',
            'location',
            'size',
            'description',
            'status',
            'image',
        ], $garden->getFillable());
    }

    /**
     * Test status badge class accessor.
     */
    public function test_status_badge_accessor_returns_correct_class(): void
    {
        $activeGarden = new Garden(['status' => 'active']);
        $this->assertEquals('badge-nature-active', $activeGarden->status_badge_class);

        $inactiveGarden = new Garden(['status' => 'inactive']);
        $this->assertEquals('badge-nature-inactive', $inactiveGarden->status_badge_class);
    }

    /**
     * Test image url accessor returns null when no image exists.
     */
    public function test_image_url_accessor_returns_null_when_empty(): void
    {
        $garden = new Garden(['image' => null]);
        $this->assertNull($garden->image_url);
    }
}
